<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::orderBy('id')->first();
        $category = Category::where('slug', 'news')->first();

        if (! $author || ! $category) {
            $this->command?->error('User or news category missing.');

            return;
        }

        $awards = 'https://en.wikipedia.org/wiki/The_Game_Awards_2026';
        $winners = 'https://www.mensjournal.com/entertainment/the-game-awards-2026-all-major-announcements-reveals-and-winners';
        $year = 'https://en.wikipedia.org/wiki/2026_in_video_games';

        // [slug, genre, game slug, date, title, excerpt, source]
        $items = [
            ['tga-2026-gta-vi-goty', 'مراسم', 'grand-theft-auto-vi', '2026-12-11', 'GTA 6 بازی سال The Game Awards 2026 شد',
                'ساخته‌ی راکستار در مراسم امسال جایزه‌ی بازی سال را برد و کارگردانی و روایت را هم از آن خود کرد.', $awards],
            ['monster-hunter-wilds-ascendance-beta', 'اکشن', null, '2026-12-11', 'Monster Hunter Wilds: Ascendance و بتای آزاد',
                'در مراسم The Game Awards تریلری از Ascendance پخش شد و بتای آزاد آن از ۱۰ تا ۱۴ دسامبر اعلام شد.', 'https://tech.yahoo.com/gaming/articles/game-awards-2026-major-announcements-000000752.html'],
            ['witcher-4-most-anticipated-2026', 'نقش‌آفرینی', null, '2026-12-11', 'The Witcher 4 منتظرترین بازی شد',
                'قسمت بعدی ویچر عنوان Most Anticipated Game مراسم امسال را گرفت.', $awards],
            ['blood-of-dawnwalker-best-rpg', 'نقش‌آفرینی', null, '2026-12-11', 'The Blood of Dawnwalker بهترین نقش‌آفرینی سال',
                'اولین ساخته‌ی استودیو Rebel Wolves جایزه‌ی بهترین بازی نقش‌آفرینی را برد.', $winners],
            ['phantom-blade-zero-best-action', 'اکشن', null, '2026-12-11', 'Phantom Blade Zero بهترین بازی اکشن',
                'اکشن رزمی استودیو S-GAME با حال‌وهوای اساطیر چینی، جایزه‌ی بهترین اکشن را گرفت.', $winners],
            ['marvel-tokon-best-fighting', 'مبارزه‌ای', null, '2026-12-11', 'Marvel Tōkon بهترین بازی مبارزه‌ای',
                'Marvel Tōkon: Fighting Souls در شاخه‌ی بازی‌های مبارزه‌ای برنده شد.', $winners],
            ['galactic-racer-best-racing', 'مسابقه‌ای', null, '2026-12-11', 'Star Wars: Galactic Racer بهترین ورزشی و مسابقه‌ای',
                'بازی مسابقه‌ای دنیای جنگ ستارگان جایزه‌ی این شاخه را برد.', $winners],
            ['gta-vi-out-now', 'جهان‌باز', 'grand-theft-auto-vi', '2026-11-19', 'انتظار تمام شد: GTA 6 منتشر شد',
                'بازی بعد از دو تأخیر برای PS5 و Xbox Series X|S عرضه شد. داستانش در ایالت خیالی لئونیدا می‌گذرد.', 'https://www.fragster.com/gta-6-launch-november-2026/'],
            ['zelda-ocarina-of-time-remake', 'ماجراجویی', null, '2026-11-05', 'بازگشت Ocarina of Time روی Switch 2',
                'نسخه‌ی تازه‌ی کلاسیک زلدا منتشر شد و بعدتر جایزه‌ی بهترین کارگردانی هنری را هم گرفت.', 'https://opencritic.com/browse/all/2026'],
            ['big-walk-co-op', 'همکاری', null, '2026-08-04', 'Big Walk؛ ماجراجویی دورهمی سازندگان بازی غاز',
                'ساخته‌ی House House یک ماجراجویی گروهی است که در The Game Awards بهترین بازی چندنفره شد.', $year],
            ['mina-the-hollower-indie', 'مستقل', null, '2026-05-29', 'Mina the Hollower؛ بهترین بازی مستقل امسال',
                'اکشن ماجرایی با حال‌وهوای رترو از Yacht Club Games که جایزه‌ی بهترین بازی مستقل را برد.', $year],
            ['forza-horizon-6-release', 'مسابقه‌ای', null, '2026-05-19', 'Forza Horizon 6 به جاده‌های ژاپن رفت',
                'نسخه‌ی ششم هورایزن از Playground Games برای ویندوز و Xbox Series X|S منتشر شد.', $year],
            ['resident-evil-requiem-release', 'ترسناک', null, '2026-02-27', 'Resident Evil Requiem؛ ترس دوباره برگشت',
                'قسمت تازه‌ی سری کپ‌کام منتشر شد و یکی از نامزدهای بازی سال بود.', 'https://igamemag.com/best-games-of-2026/'],
        ];

        foreach ($items as [$slug, $genre, $game, $date, $title, $excerpt, $source]) {
            if (Article::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }

            Article::create([
                'user_id' => $author->id,
                'category_id' => $category->id,
                'game_id' => $game ? Game::where('slug', $game)->value('id') : null,
                'type' => Article::TYPE_NEWS,
                'title' => $title,
                'slug' => $slug,
                'subtitle' => $genre,
                'excerpt' => $excerpt,
                'content' => "<p>{$excerpt}</p><p><a href=\"{$source}\" target=\"_blank\" rel=\"noopener\">منبع خبر</a></p>",
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => min(now(), \Illuminate\Support\Carbon::parse($date)),
                'reading_time' => 1,
            ]);
        }
    }
}
