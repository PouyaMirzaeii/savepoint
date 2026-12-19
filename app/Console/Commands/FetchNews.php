<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\NewsBody;

class FetchNews extends Command
{
    protected $signature = 'news:fetch {--limit= : حداکثر خبر در این اجرا} {--dry : فقط نمایش، بدون ذخیره}';
    protected $description = 'Fetch gaming news from RSS feeds, translate to Persian and publish';

    protected bool $quota = false;
    private function mix(array $f): array
    {
        $k = array_keys($f);
        shuffle($k);
        $o = [];
        foreach ($k as $x) { $o[$x] = $f[$x]; }
        return $o;
    }



    public function handle(): int
    {
        $max = (int) ($this->option('limit') ?: config('newsfeeds.per_run', 6));
        $dry = (bool) $this->option('dry');
        $catId = Category::where('slug', 'news')->value('id');
        if (!$catId) { $this->error('دسته‌ی news پیدا نشد'); return self::FAILURE; }

        $saved = 0;
        foreach ($this->mix(config('newsfeeds.feeds')) as $name => $url) {
            if ($saved >= $max || $this->quota) break;
            try { $items = $this->readFeed($url); }
            catch (\Throwable $e) { $this->warn("$name: ".$e->getMessage()); continue; }
            $this->line("$name: ".count($items).' آیتم');

            $took = 0;
            foreach ($items as $it) {
                if ($saved >= $max || $took >= config('newsfeeds.per_feed', 2) || $this->quota) break;
                if (Article::withTrashed()->where('source_url', $it['link'])->exists()) continue;

                if (!$this->worthIt($it['title'])) continue;
                $desc = $this->pageDescription($it['link']);
                if (mb_strlen($desc) > mb_strlen($it['summary'])) $it['summary'] = $desc;
                if (mb_strlen($it['summary']) < config('newsfeeds.min_summary', 90)) continue;

                $title = $this->fa(NewsBody::cleanTitle($it['title']));
                if (!$title || mb_strlen($title) > config('newsfeeds.max_fa_title', 85)) continue;
                $faParas = [];
                foreach (NewsBody::paragraphs(($it = $this->withPage($it))['body'] ?? '', $it['summary'], (int) config('newsfeeds.body_chars', 1200)) as $pp) {
                    $t = $this->faLong($pp);
                    if ($t) $faParas[] = $t;
                    if ($this->quota) break;
                }
                $sum = $faParas[0] ?? null;
                if (!$sum) continue;

                $this->info("  • $title");
                foreach ($faParas as $pp) $this->line("    $pp");
                $took++; $saved++;
                if ($dry) continue;

                $slug = Str::limit(Str::slug($it['title']), 60, '').'-'.substr(md5($it['link']), 0, 6);
                $cover = $this->cover($it['image'], $slug, $it['link'] ?? null);
                $body = NewsBody::html($faParas, $name, $it['link']);

                $a = new Article();
                $a->forceFill([
                    'user_id' => 1, 'category_id' => $catId, 'type' => Article::TYPE_NEWS,
                    'title' => $title, 'slug' => $slug, 'subtitle' => $name,
                    'excerpt' => Str::limit($sum ?: $title, 200), 'content' => $body,
                    'cover_image' => $cover, 'status' => Article::STATUS_PUBLISHED,
                    'published_at' => $it['date'], 'reading_time' => 1,
                    'source_url' => $it['link'], 'source_name' => $name,
                    'video_id' => $it['video'] ?? null,
                ])->save();
            }
        }
        $this->info(($dry ? '[آزمایشی] ' : '')."تمام شد؛ $saved خبر");
        if ($this->quota) $this->warn('سهمیه‌ی ترجمه‌ی امروز تموم شد؛ دفعه‌ی بعد ادامه می‌دم.');
        return self::SUCCESS;
    }

    private function worthIt(string $title): bool
    {
        if (mb_strlen($title) > config('newsfeeds.max_title', 70)) return false;
        $t = mb_strtolower($title);
        foreach (config('newsfeeds.exclude', []) as $w) if (str_contains($t, mb_strtolower($w))) return false;
        foreach (array_merge(config('newsfeeds.include', []), config('newsfeeds.keep', [])) as $w)
            if (str_contains($t, mb_strtolower($w))) return true;
        return false;
    }

    private function pageDescription(string $url): string
    {
        try {
            $r = Http::timeout(15)->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) SavePointBot/1.0', 'Accept-Language' => 'en',
            ])->get($url);
            if (!$r->ok()) return '';
            $h = substr($r->body(), 0, 200000);
            foreach ([
                '/<meta[^>]+property=["\']og:description["\'][^>]+content=["\']([^"\']+)/i',
                '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:description["\']/i',
                '/<meta[^>]+name=["\']description["\'][^>]+content=["\']([^"\']+)/i',
            ] as $re) {
                if (preg_match($re, $h, $mm)) return $this->summary(html_entity_decode($mm[1], ENT_QUOTES | ENT_HTML5));
            }
        } catch (\Throwable) {}
        return '';
    }
    protected function readFeed(string $url): array
    {
        $r = Http::timeout(45)->withHeaders(['User-Agent' => 'SavePointBot/1.0 (student project)'])->get($url);
        if (!$r->ok()) throw new \RuntimeException('HTTP '.$r->status());
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($r->body(), 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$xml) throw new \RuntimeException('XML نامعتبر');

        $nodes = isset($xml->channel->item) ? $xml->channel->item : $xml->entry;
        $out = [];
        foreach ($nodes as $n) {
            $link = (string) $n->link;
            if ($link === '' && isset($n->link)) {
                foreach ($n->link as $l) {
                    $at = $l->attributes();
                    if (!isset($at['rel']) || (string) $at['rel'] === 'alternate') { $link = (string) $at['href']; break; }
                }
            }
            $raw = (string) ($n->description ?: ($n->summary ?: $n->content));
            $enc = (string) ($n->children('http://purl.org/rss/1.0/modules/content/')->encoded ?? '');
            $summary = $this->summary(mb_strlen(strip_tags($enc)) > mb_strlen(strip_tags($raw)) ? $enc : $raw);
            $date = (string) ($n->pubDate ?: ($n->published ?: $n->updated));
            try { $d = $date ? Carbon::parse($date) : now(); } catch (\Throwable) { $d = now(); }
            if ($d->isFuture()) $d = now();

            if ($link && (string) $n->title !== '') {
                $out[] = [
                    'title' => trim(html_entity_decode(strip_tags((string) $n->title))),
                    'link' => $link, 'summary' => $summary,
                    'image' => $this->image($n, $raw.$enc), 'date' => $d,
                    'body' => (mb_strlen(strip_tags($enc)) > mb_strlen(strip_tags($raw)) ? $enc : $raw),
                    'video' => NewsBody::videoId($raw.$enc),
                ];
            }
        }
        return $out;
    }

    private function summary(string $html): string
    {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html))));
        if ($t === '') return '';
        $s = preg_split('/(?<=[.!?])\s+/u', $t);
        $r = '';
        $cap = (int) config('newsfeeds.summary_chars', 480);
        foreach ($s as $x) { if (mb_strlen($r.' '.$x) > $cap && $r !== '') break; $r = trim($r.' '.$x); if (mb_strlen($r) >= $cap * 0.7) break; }
        return Str::limit($r, $cap + 40, '');
    }

    private function image($n, string $html): ?string
    {
        $c = [];
        $m = $n->children('http://search.yahoo.com/mrss/');
        foreach ($m->content ?? [] as $x) { $u = (string) $x->attributes()['url']; if ($u) $c[] = $u; }
        if (isset($m->thumbnail)) { $u = (string) $m->thumbnail->attributes()['url']; if ($u) $c[] = $u; }
        if (isset($n->enclosure)) {
            $at = $n->enclosure->attributes();
            if (str_starts_with((string) $at['type'], 'image')) $c[] = (string) $at['url'];
        }
        if (preg_match_all('/<img[^>]+src=["\']([^"\']+)/i', $html, $mm)) foreach ($mm[1] as $u) $c[] = $u;
        if (preg_match_all('#https?://[^"\'<>\s\\\\]+\.(?:jpe?g|png|webp)#i', html_entity_decode($html), $mm)) foreach ($mm[0] as $u) $c[] = $u;

        $c = array_values(array_unique(array_filter($c, fn ($u) => $u && ! preg_match('/\.gif(\?|$)|pixel|tracking|1x1|avatar|gravatar|\/logo|icon/i', $u))));
        if (! $c) return null;

        // اندازه‌ی داخل اسم فایل (.1920x1080. یا -300x168.) رو می‌خونیم و بزرگ‌ترین رو برمی‌داریم
        $score = function (string $u): int {
            if (preg_match('/[.\-_](\d{3,4})x(\d{3,4})\.(?:jpe?g|png|webp)/i', $u, $x)) return (int) $x[1];
            if (preg_match('/[?&]w(?:idth)?=(\d{3,4})/i', $u, $x)) return (int) $x[1];
            return 1000;
        };
        usort($c, fn ($a, $b) => $score($b) <=> $score($a));
        return $c[0];
    }

    private function cover(?string $url, string $slug, ?string $page = null): ?string
    {
        $ua = 'Mozilla/5.0 (X11; Linux x86_64) SavePointBot/1.0';
        $get = function (?string $u) use ($ua) {
            if (!$u) return null;
            try {
                $r = Http::timeout(30)->withUserAgent($ua)->get($u);
                if (!$r->ok() || strlen($r->body()) < 5000) return null;
                $ct = strtolower((string) $r->header('Content-Type'));
                $ext = str_contains($ct, 'png') ? 'png' : (str_contains($ct, 'webp') ? 'webp' : ((str_contains($ct, 'jpeg') || str_contains($ct, 'jpg')) ? 'jpg' : null));
                if (!$ext) return null;
                $w = (int) (@getimagesizefromstring($r->body())[0] ?? 0);
                return ['body' => $r->body(), 'ext' => $ext, 'w' => $w];
            } catch (\Throwable) { return null; }
        };

        $best = $get($url);
        if ((!$best || $best['w'] < 1400) && $page) {
            $cands = [];
            if ($url) {
                $big = preg_replace('/-\d{2,4}x\d{2,4}(\.\w+)$/', '$1', $url);
                if ($big && $big !== $url) $cands[] = $big;
            }
            try {
                $html = Http::timeout(30)->withUserAgent($ua)->get($page)->body();
                $pats = [
                    '/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i',
                    '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i',
                    '/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i',
                ];
                foreach ($pats as $pt) {
                    if (preg_match($pt, $html, $mm)) {
                        $u = html_entity_decode($mm[1]);
                        if (str_starts_with($u, '//')) $u = 'https:'.$u;
                        $cands[] = $u;
                        break;
                    }
                }
            } catch (\Throwable) {}
            foreach ($cands as $c) {
                $x = $get($c);
                if ($x && (!$best || $x['w'] > $best['w'])) $best = $x;
            }
        }
        if (!$best) return null;
        $path = "news/$slug.{$best['ext']}";
        Storage::disk('public')->put($path, $best['body']);
        return $path;
    }

    /** ترجمه‌ی انگلیسی به فارسی با MyMemory (رایگان) + خودمونی‌سازی */
    protected function page(string $url): ?string
    {
        try {
            $r = \Illuminate\Support\Facades\Http::timeout(12)->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64; rv:120.0) Gecko/20100101 Firefox/120.0',
                'Accept-Language' => 'en',
            ])->get($url);
            return $r->successful() ? $r->body() : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /** اگه متن فید کوتاه بود، متن صفحه‌ی منبع (و ویدیوی مقاله) را می‌گیرد */
    protected function withPage(array $it): array
    {
        $have = mb_strlen(trim(strip_tags((string) ($it['body'] ?? ''))));
        if ($have >= 900 || empty($it['link'])) return $it;
        $pg = $this->page($it['link']);
        if (! $pg) return $it;
        $a = NewsBody::pageArticle($pg);
        if (mb_strlen(strip_tags($a['html'])) > $have) $it['body'] = $a['html'];
        if (empty($it['video']) && $a['video']) $it['video'] = $a['video'];
        return $it;
    }

    /** ترجمه‌ی پاراگراف بلند: تکه‌تکه؛ سقف هر تکه بر حسب بایت (محدودیت سرویس ۵۰۰ بایت است) */
    protected function faLong(string $p): ?string
    {
        $p = strtr($p, ["\u{2019}" => "'", "\u{2018}" => "'", "\u{201C}" => '"', "\u{201D}" => '"',
            "\u{2013}" => '-', "\u{2014}" => '-', "\u{2026}" => '...', "\u{00A0}" => ' ']);
        $max = 380;
        if (strlen($p) <= $max) return $this->fa($p);
        $chunks = [];
        $cur = '';
        foreach (preg_split('/(?<=[.!?])\s+/u', $p) as $sn) {
            while (strlen($sn) > $max) {
                if ($cur !== '') { $chunks[] = $cur; $cur = ''; }
                $cut = mb_strcut($sn, 0, $max);
                $sp = strrpos($cut, ' ');
                if ($sp !== false && $sp > $max * 0.5) $cut = substr($cut, 0, $sp);
                $chunks[] = $cut;
                $sn = ltrim((string) substr($sn, strlen($cut)));
            }
            if ($sn === '') continue;
            if ($cur !== '' && strlen($cur) + 1 + strlen($sn) > $max) { $chunks[] = $cur; $cur = ''; }
            $cur = $cur === '' ? $sn : $cur.' '.$sn;
        }
        if ($cur !== '') $chunks[] = $cur;
        $out = [];
        foreach ($chunks as $c) {
            $t = $this->fa($c);
            if (! $t) return null;
            $out[] = $t;
        }
        return implode(' ', $out);
    }

    protected bool $gtxOff = false;
    protected int $gtxFail = 0;
    protected string $gtxErr = '';

    /** مترجم اول: گوگل (آدرس رایگان و غیررسمی)؛ با تلاش دوباره، اگه نشد null و مترجم قبلی ادامه می‌دهد */
    protected function gtx(string $c): ?string
    {
        if ($this->gtxOff) return null;
        for ($try = 0; $try < 3; $try++) {
            try {
                $r = Http::timeout(15)->withHeaders(['User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64; rv:120.0) Gecko/20100101 Firefox/120.0'])
                    ->get('https://translate.googleapis.com/translate_a/single', ['client' => 'gtx', 'sl' => 'en', 'tl' => 'fa', 'dt' => 't', 'q' => $c]);
                $this->gtxErr = 'HTTP '.$r->status();
                $j = $r->json();
                if ($r->ok() && is_array($j) && isset($j[0]) && is_array($j[0])) {
                    $t = '';
                    foreach ($j[0] as $seg) {
                        if (is_array($seg) && isset($seg[0])) $t .= $seg[0];
                    }
                    if ($t !== '') {
                        $this->gtxFail = 0;
                        usleep(1200000);
                        return $t;
                    }
                }
            } catch (\Throwable $e) {
                $this->gtxErr = $e->getMessage();
            }
            sleep($this->gtxErr === 'HTTP 429' ? 45 : 3 * ($try + 1));
        }
        if (++$this->gtxFail >= 2) $this->gtxOff = true;
        return null;
    }

    protected function fa(string $text): ?string
    {
        $text = trim($text);
        if ($text === '' || $this->quota) return null;

        $keep = config('newsfeeds.keep', []);
        usort($keep, fn ($a, $b) => strlen($b) <=> strlen($a));
        $map = [];
        foreach ($keep as $i => $term) {
            $text = preg_replace_callback('/(?<![\w])'.preg_quote($term, '/').'(?![\w])/iu', function ($m) use (&$map, $i) {
                $k = 'ZQ'.$i.'ZQ'; $map[$k] = $m[0]; return $k;
            }, $text);
        }

        $chunks = []; $cur = '';
        foreach (preg_split('/(?<=[.!?])\s+/u', $text) as $s0) {
            foreach (explode("\n", wordwrap($s0, 380, "\n", true)) as $s) {
                if ($cur !== '' && strlen($cur.' '.$s) > 420) { $chunks[] = $cur; $cur = $s; }
                else $cur = trim($cur.' '.$s);
            }
        }
        if ($cur !== '') $chunks[] = $cur;

        $out = [];
        foreach ($chunks as $c) {
            if (($g = $this->gtx($c)) !== null) { $out[] = $g; continue; }
            try {
                $r = Http::timeout(20)->get('https://api.mymemory.translated.net/get', array_filter([
                    'q' => $c, 'langpair' => 'en|fa', 'de' => config('newsfeeds.email'),
                ]));
            } catch (\Throwable) { return null; }
            $j = $r->json(); $t = $j['responseData']['translatedText'] ?? null;
            if ($t && str_contains($t, 'MYMEMORY WARNING')) {
                if (str_contains($t, 'USED ALL')) $this->quota = true; else $this->warn('MyMemory: '.$t);
                return null;
            }
            if (!$r->ok() || (int) ($j['responseStatus'] ?? 0) !== 200 || !$t) return null;
            $out[] = $t;
        }

        $o = html_entity_decode(implode(' ', $out), ENT_QUOTES | ENT_HTML5);
        $o = str_replace(['ي', 'ك'], ['ی', 'ک'], $o);
        $o = str_replace([',', ';', '?'], ['،', '؛', '؟'], $o);
        $o = strtr($o, config('newsfeeds.casual', []));
        $o = preg_replace_callback('/(?<![A-Za-z])(?<![A-Za-z]\s)\d+(?![A-Za-z])/u', fn ($m) => strtr($m[0], '0123456789', '۰۱۲۳۴۵۶۷۸۹'), $o);
        $o = preg_replace_callback('/ZQ\s*(\d+)\s*ZQ/i', fn ($m) => $map['ZQ'.$m[1].'ZQ'] ?? '', $o);
        return trim(preg_replace('/\s+/u', ' ', $o));
    }
}
