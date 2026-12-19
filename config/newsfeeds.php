<?php
return [
    'per_run' => 8,   // حداکثر خبر جدید در هر اجرا
    'per_feed' => 2,  // حداکثر از هر سایت
    'max_title' => 70,       // حداکثر طول عنوان انگلیسی
    'max_fa_title' => 85,    // حداکثر طول عنوان فارسی
    'body_chars' => 3200,   // سقف طول متن گسترده‌ی هر خبر (خلاصه با لینک منبع، نه کپی کامل)
    'summary_chars' => 480,   // طول خلاصه‌ی هر خبر
    'min_summary' => 90,   // حداقل طول خلاصه (کاراکتر)
    'include' => [ /*prefer*/ 'interview', 'director', ' says', ' told ', 'creator', 'actor', 'voice actor',
        'announce', 'reveal', 'release date', 'launch', 'trailer', 'delay', 'confirm', 'leak', 'sequel',
        'remake', 'remaster', 'dlc', 'expansion', 'game awards', 'game of the year', 'goty', 'layoffs',
        'acquire', 'acquisition', 'shut down', 'sales', 'record', 'demo', 'beta', 'early access',
        'switch 2', 'ps5', 'xbox', 'steam', 'patch', 'season', 'free',
        'nintendo direct', 'state of play', 'summer game fest', 'showcase', 'release', 'coming', 'revealed', 'officially',
        'mass effect', 'hades', 'marvel', 'batman', 'persona', 'monster hunter', 'street fighter', 'tekken', 'diablo',
        'overwatch', 'assassin', 'far cry', 'borderlands', 'destiny', 'marathon', 'helldivers', 'palworld', 'fable',
        'gears of war', 'forza', 'dragon age', 'oblivion', 'metroid', 'kirby', 'donkey kong', 'hollow knight',
    ],
    'exclude' => [
        'deal', 'discount', 'best ', 'top ', 'guide', 'how to', 'wordle', 'quiz', 'tier list', 'review',
        'streamer', 'gadget', 'headset', 'keyboard', 'mouse', 'monitor', 'chair', 'controller', 'laptop',
        'gpu', 'graphics card', 'cpu', 'ssd', 'today', 'connections', 'answers', 'hint', 'giveaway',
        'black friday', 'cyber monday', 'prime day', 'lego', 'funko', 'merch', 'netflix', 'movie',
        'tv show', 'anime', 'cosplay', 'nyt',
        'locations', 'where to find', 'walkthrough', 'sci-fi', 'film', 'tv series', 'every ', 'all the ', 'puzzle', 'solution', 'unlock',
    ],
    'email' => env('NEWS_TRANSLATE_EMAIL'), // اختیاری: سهمیه‌ی ترجمه‌ی روزانه را بیشتر می‌کند

    'feeds' => [
        'PC Gamer' => 'https://www.pcgamer.com/rss/',
        'Eurogamer' => 'https://www.eurogamer.net/feed',
        'GamesRadar' => 'https://www.gamesradar.com/rss/',
        'Rock Paper Shotgun' => 'https://www.rockpapershotgun.com/feed',
        'Polygon' => 'https://www.polygon.com/rss/index.xml',
        'GameSpot' => 'https://www.gamespot.com/feeds/news/',
    ],

    // اسم‌هایی که ترجمه نمی‌شن و انگلیسی می‌مونن
    'keep' => [
        'Elden Ring', 'Expedition 33', 'Clair Obscur', 'The Witcher 4', 'The Witcher', 'Cyberpunk 2077',
        'GTA 6', 'GTA VI', 'Grand Theft Auto', 'Red Dead Redemption', 'Resident Evil', 'Silent Hill',
        'Hollow Knight', 'Silksong', "Baldur's Gate 3", 'Dark Souls', 'Bloodborne', 'Sekiro', 'God of War',
        'Spider-Man', 'Final Fantasy', 'Zelda', 'Mario', 'Pokémon', 'Minecraft', 'Fortnite', 'Valorant',
        'Call of Duty', 'Battlefield', 'Halo', 'Starfield', 'Fallout', 'Skyrim', 'Elder Scrolls',
        'PlayStation', 'PS5', 'Xbox', 'Nintendo Switch 2', 'Nintendo Switch', 'Steam Deck', 'Steam',
        'Epic Games', 'Ubisoft', 'Capcom', 'FromSoftware', 'Rockstar', 'CD Projekt', 'Bethesda',
        'Sandfall Interactive', 'Hogwarts Legacy', 'Death Stranding', 'Metal Gear', 'Nintendo', 'Sony', 'Microsoft',
    ],

    // خودمونی‌کردن ترجمه
    'casual' => [
        'می‌باشد' => 'است', 'گردید' => 'شد', 'نموده است' => 'کرده', 'نمود' => 'کرد',
        'بازیکنان' => 'بازیکن‌ها', 'سازندگان' => 'سازنده‌ها', 'توسعه‌دهندگان' => 'سازنده‌ها',
        'بازی‌های ویدیویی' => 'بازی‌ها', 'بازی ویدیویی' => 'بازی', 'ویدیوگیم' => 'بازی',
        'انتشار یافت' => 'منتشر شد', 'معرفی نمود' => 'معرفی کرد', 'نسخه نمایشی' => 'دمو',
        'به‌روزرسانی' => 'آپدیت', 'بروزرسانی' => 'آپدیت', 'عنوان بازی' => 'بازی',
    ],
];
