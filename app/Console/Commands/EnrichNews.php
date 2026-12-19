<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Support\NewsBody;

class EnrichNews extends FetchNews
{
    protected $signature = 'news:enrich {--limit=12 : حداکثر خبر در این اجرا} {--dry : فقط نمایش، بدون ذخیره} {--force : خبرهای کامل‌شده را هم دوباره بساز}';
    protected $description = 'متن کامل‌تر و ویدیوی خبرهای قبلی را از فید منبع می‌گیرد';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $dry = (bool) $this->option('dry');

        $todo = Article::where('type', 'news')->whereNotNull('source_url')->get()
            ->filter(fn ($a) => $this->option('force') || ! str_contains((string) $a->content, '<!--rich-->'))
            ->keyBy('source_url');
        $this->info('خبر قدیمی برای کامل‌کردن: '.$todo->count());

        $done = 0;
        foreach (config('newsfeeds.feeds') as $name => $url) {
            if ($done >= $limit || $this->quota) break;
            try { $items = $this->readFeed($url); }
            catch (\Throwable $e) { $this->warn("$name: ".$e->getMessage()); continue; }

            foreach ($items as $it) {
                if ($done >= $limit || $this->quota) break;
                $a = $todo->get($it['link']);
                if (! $a) continue;

                $faParas = [];
                foreach (NewsBody::paragraphs($it['body'] ?? '', $it['summary'], (int) config('newsfeeds.body_chars', 1200)) as $p) {
                    $t = $this->fa($p);
                    if ($t) $faParas[] = $t;
                    if ($this->quota) break;
                }
                if (! $faParas) continue;

                $this->info("• {$a->title}".(($it['video'] ?? null) ? "  [video: {$it['video']}]" : ''));
                if ($dry) {
                    foreach ($faParas as $p) $this->line("    $p");
                    $done++;
                    continue;
                }

                $a->forceFill([
                    'content' => NewsBody::html($faParas, $name, $it['link']),
                    'video_id' => $it['video'] ?? $a->video_id,
                ])->save();
                $done++;
            }
        }

        $this->info(($dry ? '[آزمایشی] ' : '')."کامل شد: $done خبر");
        if ($this->quota) $this->warn('سهمیه‌ی ترجمه‌ی امروز تموم شد؛ بعداً دوباره اجرا کن.');
        return self::SUCCESS;
    }
}
