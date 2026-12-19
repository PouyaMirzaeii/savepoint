<?php

namespace App\Support;

class NewsBody
{
    /** عنوان انگلیسی را قبل از ترجمه تمیز می‌کند: «Wow, ...» و مانند آن حذف می‌شود */
    public static function cleanTitle(string $t): string
    {
        $orig = trim(html_entity_decode($t, ENT_QUOTES | ENT_HTML5));
        $t = $orig;
        for ($i = 0; $i < 2; $i++) {
            $t = preg_replace('/^(?:wow|whoa|woah|oh|ooh|yikes|hey|huh|damn|well|wait|okay|ok|omg|lol|geez|gosh|man|boy)\b\s*[,!:\x{2013}\x{2014}\-\x{2026}]+\s*/iu', '', $t);
        }
        $t = trim((string) $t);
        if (mb_strlen($t) < 12) return $orig;
        return mb_strtoupper(mb_substr($t, 0, 1)).mb_substr($t, 1);
    }

    /** پاراگراف‌های متن خبر؛ خلاصه‌ی گسترده با سقف طول، نه کپی کامل مقاله */
    public static function paragraphs(string $html, string $fallback = '', int $cap = 1200): array
    {
        $h = preg_replace('#<(script|style|figure|figcaption|aside|nav|iframe)\b.*?</\1>#is', ' ', $html);
        $h = preg_replace('#<br\s*/?>#i', "\n", (string) $h);
        $h = preg_replace('#</(p|div|li|h[1-6]|blockquote)>#i', "\n\n", (string) $h);
        $t = html_entity_decode(strip_tags((string) $h), ENT_QUOTES | ENT_HTML5);
        $t = str_replace("\xC2\xA0", ' ', $t);

        $out = [];
        $len = 0;
        foreach (preg_split('/\n+/', $t) as $p) {
            $p = trim((string) preg_replace('/\s+/u', ' ', $p));
            if (mb_strlen($p) < 45) continue;
            if (preg_match('/appeared first on|display name|log out and|log back in|before you can comment|weekly roundup|round-up of|stories from the communit|freelanc|terms and conditions|privacy policy|contact me|unsubscribe|your inbox|curated by|hand-?picked|best deals|stay up to date|stay up-to-date|^want more|^read more|^follow us|^subscribe|^sign up|^source:|affiliate|^related:|^more:|click here|newsletter|^via |^image credit/iu', $p)) continue;
            if ($len + mb_strlen($p) > $cap) {
                if (! $out) $out[] = self::cut($p, $cap);
                break;
            }
            $out[] = $p;
            $len += mb_strlen($p);
            if (count($out) >= 12) break;
        }

        // اگه متن بدنه از خلاصه کوتاه‌تر بود، خود خلاصه بهتره
        $flen = mb_strlen($fallback);
        $olen = array_sum(array_map('mb_strlen', $out));
        if ($fallback !== '' && (! $out || $olen < $flen * 0.8)) return [$fallback];
        return $out;
    }

    private static function cut(string $p, int $cap): string
    {
        if (mb_strlen($p) <= $cap) return $p;
        $s = mb_substr($p, 0, $cap);
        $i = max((int) mb_strrpos($s, '. '), (int) mb_strrpos($s, '! '), (int) mb_strrpos($s, '? '));
        return $i > $cap * 0.5 ? mb_substr($s, 0, $i + 1) : rtrim($s, ' ,;:').'…';
    }

    /** شناسه‌ی ویدیوی یوتیوب (embed / watch / youtu.be) اگه تو متن باشه */
    public static function videoId(string $html): ?string
    {
        $h = html_entity_decode($html, ENT_QUOTES | ENT_HTML5);
        if (preg_match_all('~(?:youtube(?:-nocookie)?\.com/(?:embed/|watch\?[^"\'\s<>]*?v=)|youtu\.be/)([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])~i', $h, $m)) {
            foreach ($m[1] as $id) {
                if ($id !== 'videoseries') return $id;
            }
        }
        return null;
    }

    /** بدنه‌ی HTML خبر: پاراگراف‌ها + منبع + توضیح ترجمه‌ی خودکار */
    public static function html(array $paras, string $name, string $link): string
    {
        $h = '<!--rich--><!--x2-->';
        foreach ($paras as $p) {
            $h .= '<p>'.e($p).'</p>';
        }
        $h .= '<p>منبع: <a href="'.e($link).'" target="_blank" rel="nofollow noopener">'.e($name).' ↗</a></p>';
        return $h;
    }

    /** متن اصلی صفحه‌ی خبر (از HTML صفحه) + ویدیوی داخل مقاله */
    public static function pageArticle(string $raw): array
    {
        $ld = '';
        if (preg_match_all('#<script[^>]+application/ld\+json[^>]*>(.*?)</script>#is', $raw, $m)) {
            foreach ($m[1] as $j) {
                $stack = [json_decode(trim($j), true)];
                while ($stack) {
                    $x = array_pop($stack);
                    if (! is_array($x)) continue;
                    if (! empty($x['articleBody']) && is_string($x['articleBody'])) { $ld = $x['articleBody']; break 2; }
                    foreach ($x as $v) { if (is_array($v)) $stack[] = $v; }
                }
            }
        }

        $page = (string) preg_replace('#<(script|style|noscript|svg|form|figure|figcaption|aside|nav|footer|header)\b[^>]*>.*?</\1>#is', ' ', $raw);
        $region = $page;
        if (preg_match_all('#<article\b[^>]*>.*?</article>#is', $page, $a) && $a[0]) {
            usort($a[0], fn ($x, $y) => strlen($y) <=> strlen($x));
            $region = $a[0][0];
        } elseif (preg_match('#<main\b[^>]*>.*?</main>#is', $page, $mm)) {
            $region = $mm[0];
        }

        $html = '';
        if (preg_match_all('#<p\b[^>]*>(.*?)</p>#is', $region, $pm)) {
            foreach ($pm[1] as $p) $html .= '<p>'.$p.'</p>';
        }
        if (mb_strlen(strip_tags($html)) < 500 && $ld !== '') {
            $html = '<p>'.preg_replace('/\n+/', '</p><p>', htmlspecialchars($ld, ENT_NOQUOTES)).'</p>';
        }

        $video = null;
        if (preg_match('#<meta[^>]+(?:property|name)=["\']og:video(?::url|:secure_url)?["\'][^>]*content=["\']([^"\']+)#i', $raw, $v)) {
            $video = self::videoId($v[1]);
        }
        if (! $video && preg_match_all('#<article\b[^>]*>.*?</article>#is', $raw, $ra) && $ra[0]) {
            usort($ra[0], fn ($x, $y) => strlen($y) <=> strlen($x));
            if (preg_match_all('#<iframe[^>]+(?:data-)?src=["\']([^"\']+)#i', $ra[0][0], $im)) {
                foreach ($im[1] as $src) {
                    if ($id = self::videoId($src)) { $video = $id; break; }
                }
            }
        }

        return ['html' => $html, 'video' => $video];
    }
}
