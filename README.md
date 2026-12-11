# SAVEPOINT

وبلاگ و مگزین گیمینگ فارسی (مقالات، اخبار، نقد و بررسی، نظر مخاطبان) ساخته‌شده با **Laravel**، پروژه‌ی درس «پروژه نرم‌افزار» (مهندسی کامپیوتر).

A Persian game-magazine web app built with Laravel: articles, news, reviews, per-game reader comments, trailer player, dark/light theme.

## امکانات / Features

- مقاله‌ها و اخبار با فهرست مطالب خودکار، بخش اسپویل بازشونده و زمان مطالعه
- صفحه‌ی «نظر مخاطبان» با کارت‌های رنگی و پخش کلیپ بازی روی هاور
- بخش دیدگاه و پاسخ تو‌در‌تو برای هر مقاله
- پخش‌کننده‌ی تریلر با سرعت پخش، تغییر اندازه، دانلود و زیرنویس فارسی
- چندزبانه (فارسی / English) و تم تیره و روشن

## نیازمندی‌ها / Requirements

PHP 8.4+ ، Composer ، Node.js 20+ ، MariaDB/MySQL

## نصب و اجرا / Setup

```bash
git clone https://github.com/PouyaMirzaeii/savepoint.git
cd savepoint
composer install
cp .env.example .env
php artisan key:generate
# تنظیمات دیتابیس را در .env وارد کنید، سپس:
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve        # http://localhost:8000
```

> هشدار: قبل از اجرای `php artisan db:seed` از دیتابیس بکاپ بگیرید؛ سیدر مقاله‌ها را بازنویسی می‌کند.

متن مقاله‌های بلند در `database/content/articles/` است.

## فایل‌های رسانه‌ای

تصاویر، کلیپ‌ها و تریلرها (`storage/app/public`) به‌خاطر حجم در مخزن نیستند. تریلرها با `yt-dlp` دانلود و در `storage/app/public/trailers/<slug>.mp4` گذاشته می‌شوند؛ زیرنویس فارسی کنارشان به نام `<slug>.fa.vtt`.

## فناوری‌ها

Laravel · Blade · Alpine.js · Tailwind CSS · Vite · MariaDB
