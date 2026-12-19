<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Support\NewsBody;

class ExpandNews extends FetchNews
{
    protected $signature = 'news:expand {--limit=10 : حداکثر خبر در این اجرا} {--dry : فقط نمایش، بدون ذخیره} {--force : خبرهای بسط‌داده‌شده را هم دوباره بساز}';
    protected $description = 'متن خبرها را از صفحه‌ی منبع بلندتر می‌کند (خلاصه‌ی گسترده + ویدیو)';

    public function handle(): int
    {
        $limit = (int) $this->option('limit');
        $dry = (bool) $this->option('dry');
        $mail = env('NEWS_TRANSLATE_EMAIL');
        $this->line('ایمیل ترجمه در .env: '.($mail ? 'تنظیم شده' : 'تنظیم نشده (سقف روزانه کمتر است)'));

        $todo = Article::where('type', 'news')->whereNotNull('source_url')->orderByDesc('id')->get()
            ->filter(fn ($a) => $this->option('force') || ! str_contains((string) $a->content, '<!--x2-->'));
        $this->info('خبر برای بسط: '.$todo->count());

        $done = 0;
        foreach ($todo as $a) {
            if ($done >= $limit || $this->quota) break;

            $it = $this->withPage(['link' => $a->source_url, 'body' => '', 'summary' => '', 'video' => $a->video_id]);
            $paras = NewsBody::paragraphs((string) ($it['body'] ?? ''), '', (int) config('newsfeeds.body_chars', 2400));
            if (! $paras || (count($paras) < 2 && mb_strlen(implode('', $paras)) < 700)) {
                $this->warn("• {$a->title} — صفحه‌ی منبع متن کافی نداد (احتمالاً مسدود)");
                continue;
            }

            $fa = [];
            foreach ($paras as $p) {
                $t = $this->faLong($p);
                if ($this->quota) break;
                if ($t) $fa[] = $t;
            }
            if ($this->quota || ! $fa) {
                $this->warn("• {$a->title} — سهمیه‌ی ترجمه تمام شد؛ ذخیره نشد");
                break;
            }

            $this->info("• {$a->title}  (".count($fa).' پاراگراف'.(($it['video'] ?? null) ? ", video: {$it['video']}" : '').')');
            if ($dry) {
                foreach ($fa as $p) $this->line("    $p");
                $done++;
                continue;
            }

            $a->forceFill([
                'content' => NewsBody::html($fa, $a->source_name ?: ($a->subtitle ?: 'منبع'), $a->source_url),
                'video_id' => $it['video'] ?? $a->video_id,
            ])->save();
            $done++;
            usleep(600000);
        }

        if ($this->gtxErr) $this->warn('آخرین وضعیت گوگل: '.$this->gtxErr);
        $this->info(($dry ? '[آزمایشی] ' : '')."بسط داده شد: $done خبر");
        if ($this->quota) $this->warn('سهمیه‌ی ترجمه‌ی امروز تمام شد؛ بعداً دوباره اجرا کن.');
        return self::SUCCESS;
    }
}
