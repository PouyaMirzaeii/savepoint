<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'slug' => 'clair-obscur-expedition-33',
                'title' => 'Clair Obscur: Expedition 33',
                'developer' => 'Sandfall Interactive',
                'publisher' => 'Kepler Interactive',
                'release_date' => '2025-04-24',
                'platforms' => ['PC', 'PS5', 'Xbox Series'],
                'genres' => ['Turn-Based RPG', 'JRPG'],
                'description' => 'نقش‌آفرینی نوبتی با عناصر لحظه‌ای در دنیایی الهام‌گرفته از فرانسه‌ی بل‌اپوک. هر سال «پینتر» عددی را نقاشی می‌کند و هرکس به آن سن برسد محو می‌شود؛ اکسپدیشن ۳۳ آخرین تلاش برای متوقف‌کردن اوست.',
            ],
            [
                'slug' => 'bloodborne',
                'title' => 'Bloodborne',
                'developer' => 'FromSoftware',
                'publisher' => 'Sony Computer Entertainment',
                'release_date' => '2015-03-24',
                'platforms' => ['PS4'],
                'genres' => ['Soulslike', 'Action RPG', 'Horror'],
                'description' => 'اکشن نقش‌آفرینی گوتیک و کابوس‌وار از فرم‌سافتور در شهر نفرین‌شده‌ی یارنام؛ نبردهای تهاجمی و پرسرعت و روایتی پر از رمز و راز درباره‌ی بیماری، خون و هیولاها.',
            ],
            [
                'slug' => 'devil-may-cry-5',
                'title' => 'Devil May Cry 5',
                'developer' => 'Capcom',
                'publisher' => 'Capcom',
                'release_date' => '2019-03-08',
                'platforms' => ['PC', 'PS4', 'PS5', 'Xbox One', 'Xbox Series'],
                'genres' => ['Hack and Slash', 'Action'],
                'description' => 'اکشن هک‌اند‌اسلش پرسرعت و پرزرق‌وبرق با سه شخصیت قابل‌بازی (نرو، دانته و وی) و سیستم کمبوی عمیق که هر نبرد را به یک نمایش تبدیل می‌کند.',
            ],
            [
                'slug' => 'elden-ring',
                'title' => 'Elden Ring',
                'developer' => 'FromSoftware',
                'publisher' => 'Bandai Namco Entertainment',
                'release_date' => '2022-02-25',
                'platforms' => ['PC', 'PS4', 'PS5', 'Xbox One', 'Xbox Series'],
                'genres' => ['Soulslike', 'Open World', 'Action RPG'],
                'description' => 'نقش‌آفرینی جهان‌باز از فرم‌سافتور با مشارکت جرج آر. آر. مارتین در ساخت اسطوره‌ی جهان بازی. کاوش در سرزمین‌های میان، با آزادی عمل بی‌سابقه و باس‌فایت‌های فراموش‌نشدنی.',
            ],
            [
                'slug' => 'grand-theft-auto-vi',
                'title' => 'Grand Theft Auto VI',
                'developer' => 'Rockstar Games',
                'publisher' => 'Rockstar Games',
                'release_date' => null,
                'platforms' => ['PS5', 'Xbox Series'],
                'genres' => ['Open World', 'Action-Adventure'],
                'description' => 'ششمین نسخه‌ی اصلی سری گرند تفت آتو از راکستار، با داستانی در ایالت خیالی لئونیدا و شهر وایس‌سیتی.',
            ],
            [
                'slug' => 'the-witcher-3-wild-hunt',
                'title' => 'The Witcher 3: Wild Hunt',
                'developer' => 'CD Projekt Red',
                'publisher' => 'CD Projekt',
                'release_date' => '2015-05-19',
                'platforms' => ['PC', 'PS4', 'PS5', 'Xbox One', 'Xbox Series', 'Switch'],
                'genres' => ['Open World', 'Action RPG'],
                'description' => 'نقش‌آفرینی جهان‌باز با شخصیت گرالت از ریویا که برای یافتن دختر خوانده‌اش سیری راهی سفری بزرگ می‌شود؛ مأموریت‌های فرعی آن هنوز الگوی صنعت‌اند.',
            ],
            [
                'slug' => 'red-dead-redemption-2',
                'title' => 'Red Dead Redemption 2',
                'developer' => 'Rockstar Games',
                'publisher' => 'Rockstar Games',
                'release_date' => '2018-10-26',
                'platforms' => ['PC', 'PS4', 'Xbox One'],
                'genres' => ['Open World', 'Western', 'Action-Adventure'],
                'description' => 'وسترن جهان‌باز راکستار؛ سرگذشت آرتور مورگان و باند ون در لیند در روزهای پایانی غرب وحشی، با جزئیات و روایتی بی‌نظیر.',
            ],
            [
                'slug' => 'god-of-war-2018',
                'title' => 'God of War (2018)',
                'developer' => 'Santa Monica Studio',
                'publisher' => 'Sony Interactive Entertainment',
                'release_date' => '2018-04-20',
                'platforms' => ['PC', 'PS4', 'PS5'],
                'genres' => ['Action-Adventure', 'Hack and Slash'],
                'description' => 'کریتوس و پسرش آترئوس در دنیای اساطیر نورس؛ بازتعریف سری با نبردهای نزدیک‌دوربین و روایتی پدرانه که یک‌تکه و بدون برش نمایش داده می‌شود.',
            ],
            [
                'slug' => 'sekiro-shadows-die-twice',
                'title' => 'Sekiro: Shadows Die Twice',
                'developer' => 'FromSoftware',
                'publisher' => 'Activision',
                'release_date' => '2019-03-22',
                'platforms' => ['PC', 'PS4', 'Xbox One'],
                'genres' => ['Soulslike', 'Action-Adventure'],
                'description' => 'اکشن ماجرایی با شمشیر در ژاپن دوران سنگوکو؛ نبردی مبتنی بر ریتم و پرری که تسلط بر آن حس پیروزی عجیبی می‌دهد.',
            ],
            [
                'slug' => 'baldurs-gate-3',
                'title' => "Baldur's Gate 3",
                'developer' => 'Larian Studios',
                'publisher' => 'Larian Studios',
                'release_date' => '2023-08-03',
                'platforms' => ['PC', 'PS5', 'Xbox Series'],
                'genres' => ['Turn-Based RPG', 'CRPG'],
                'description' => 'نقش‌آفرینی نوبتی بر پایه‌ی قوانین دانجنز اند دراگونز با انتخاب‌هایی که واقعاً داستان را عوض می‌کنند و هم‌گروهی‌هایی به‌یادماندنی.',
            ],
            [
                'slug' => 'hollow-knight',
                'title' => 'Hollow Knight',
                'developer' => 'Team Cherry',
                'publisher' => 'Team Cherry',
                'release_date' => '2017-02-24',
                'platforms' => ['PC', 'PS4', 'Xbox One', 'Switch'],
                'genres' => ['Metroidvania', 'Platformer'],
                'description' => 'متروید‌وانیای دودیمنشنی با فضایی تاریک و زیبا در پادشاهی زیرزمینی هالونست؛ کاوشی پرچالش با موسیقی و هنر فراموش‌نشدنی.',
            ],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(
                ['slug' => $game['slug']],
                $game + ['is_popular' => true],
            );
        }
    }
}
