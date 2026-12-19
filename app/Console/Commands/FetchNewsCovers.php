<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FetchNewsCovers extends Command
{
    protected $signature = 'news:covers';
    protected $description = 'عکس خبرهای بی‌عکس رو از صفحه‌ی منبع می‌گیره';

    public function handle(): int
    {
        /*tidy*/
        $fix = fn ($t) => preg_replace('/(?<=[\p{Arabic}])([.؟!؛])(?=[\p{Arabic}])/u', '$1 ', $t) ?? $t;
        foreach (Article::where('type', 'news')->whereNotNull('source_url')->get() as $t) {
            $c = $fix($t->content ?? '');
            $e = $fix($t->excerpt ?? '');
            if ($c !== ($t->content ?? '') || $e !== ($t->excerpt ?? '')) {
                $t->update(['content' => $c, 'excerpt' => $e]);
            }
        }
        $items = Article::where('type', 'news')
            ->whereNotNull('source_url')
            ->get()
            ->filter(function ($a) { /*valid*/
                if (! $a->cover_image) return true;
                $p = Storage::disk('public')->path($a->cover_image);
                return ! is_file($p) || filesize($p) < 5000 || (@getimagesize($p)[0] ?? 0) < 1000;
            });

        $this->info("بی‌عکس: {$items->count()}");

        foreach ($items as $a) {
            $img = $this->findImage($a->source_url) ?? $this->feedImage($a->source_url);
            if (! $img) { $this->warn("عکس پیدا نشد: {$a->title} | {$a->source_url}"); continue; }

            try {
                $r = Http::timeout(60)->withUserAgent('Mozilla/5.0 (X11; Linux x86_64) SavePointBot/1.0')->get($img);
            } catch (\Throwable $e) { $this->warn("دانلود نشد: {$a->title}"); continue; }

            if (! $r->ok() || strlen($r->body()) < 5000) { $this->warn("عکس خراب ({$r->status()}): {$a->title} | {$img}"); continue; }

            $nw = (int) (@getimagesizefromstring($r->body())[0] ?? 0);
            $ow = $a->cover_image ? (int) (@getimagesize(Storage::disk('public')->path($a->cover_image))[0] ?? 0) : 0;
            if ($nw <= $ow) { $this->line("بزرگ‌تر نبود: {$a->title}"); continue; }

            $type = strtolower($r->header('Content-Type') ?? '');
            $ext = str_contains($type, 'png') ? 'png' : (str_contains($type, 'webp') ? 'webp' : 'jpg');
            $path = "news/{$a->slug}.{$ext}";
            Storage::disk('public')->put($path, $r->body());
            if ($a->cover_image && $a->cover_image !== $path) Storage::disk('public')->delete($a->cover_image);
            $a->update(['cover_image' => $path]);
            $this->line("✓ {$a->title}");
        }

        return self::SUCCESS;
    }

    private function feedImage(string $url): ?string
    {
        $key = rtrim($url, '/');
        foreach (config('newsfeeds.feeds') as $feed) {
            try {
                $xml = Http::timeout(45)->withUserAgent('Mozilla/5.0 (X11; Linux x86_64; rv:130.0) Gecko/20100101 Firefox/130.0')->get($feed)->body();
            } catch (\Throwable $e) { continue; }

            preg_match_all('/<item\b.*?<\/item>/si', $xml, $items);
            foreach ($items[0] as $item) {
                if (! str_contains($item, $key)) continue;
                preg_match_all('/https?:\/\/[^"\'<>\s\\\\]+\.(?:jpe?g|png|webp)/i', html_entity_decode($item), $m);
                foreach (array_unique($m[0]) as $u) {
                    if (! preg_match('/-\d{2,4}x\d{2,4}\./', $u)) return $u;
                }
            }
        }
        return null;
    }

    private function findImage(string $url): ?string
    {
        try {
            $html = Http::timeout(30)->withUserAgent('Mozilla/5.0 (X11; Linux x86_64) SavePointBot/1.0')->get($url)->body();
        } catch (\Throwable $e) { return null; }

        $pats = [
            '/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i',
            '/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+name=["\']twitter:image["\']/i',
        ];
        foreach ($pats as $p) {
            if (preg_match($p, $html, $m)) {
                $u = html_entity_decode($m[1]);
                if (str_starts_with($u, '//')) $u = 'https:'.$u;
                if (str_starts_with($u, '/')) { $b = parse_url($url); $u = $b['scheme'].'://'.$b['host'].$u; }
                return $u;
            }
        }
        return null;
    }
}
