# SAVEPOINT

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?logo=php&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-3-06B6D4?logo=tailwindcss&logoColor=white)
![License](https://img.shields.io/badge/license-MIT-green)

A Persian-language **game magazine** built with Laravel: long-form articles, gaming news, reviews, a game catalogue, reader opinions, and a custom trailer player. University project for the *Software Project* course (Computer Engineering).

> نسخه‌ی فارسی: [README.fa.md](README.fa.md)

## Screenshots

### Home
![Home](docs/screenshots/home.png)

### Article page
![Article page](docs/screenshots/article.png)

### Reader opinions
![Reader opinions](docs/screenshots/opinions.png)

### Game catalogue
![Game catalogue](docs/screenshots/games.png)

### News
![News](docs/screenshots/news.png)


## Features

- **Articles & news** with auto-generated table of contents, estimated reading time, and collapsible **spoiler sections** (story summary first, full story on click)
- **Game catalogue** with covers, tags and per-game pages
- **Reader opinions** page: comments grouped per game as colourful cards; hover plays a short game clip
- **Comments** with nested replies, likes and bookmarks
- **Trailer player**: playback speed, resizable player, download, Persian subtitles (WebVTT)
- **RTL-first UI** (Persian / English), dark and light themes

## Tech stack

Laravel 13 · PHP 8.4 · Blade · Alpine.js · Tailwind CSS 3 · Vite · MariaDB/MySQL

## Getting started

Requirements: PHP 8.4+, Composer, Node.js 20+, MariaDB or MySQL.

```bash
git clone https://github.com/PouyaMirzaeii/savepoint.git
cd savepoint
composer install
cp .env.example .env
php artisan key:generate
# create an empty database first, e.g.:
#   mysql -u root -p -e "CREATE DATABASE savepoint CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
# then set DB_USERNAME / DB_PASSWORD in .env (MariaDB/MySQL is required, SQLite is not supported):
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve        # http://localhost:8000
```

> **Warning:** back up your database before running `php artisan db:seed`; the seeders overwrite article content.

Long-form article sources live in `database/content/articles/`.

## Quick demo (sample data)

Download these files from the [v1.0.0 release](https://github.com/PouyaMirzaeii/savepoint/releases/tag/v1.0.0):
`savepoint-demo.sql` (database), `savepoint-media.zip` (images and clips) and, optionally, `savepoint-trailers.zip` (trailers, ~590 MB).

```bash
# On Fedora/MariaDB use "sudo mariadb" instead of "mysql -u root -p"
mysql -u root -p -e "CREATE DATABASE savepoint CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p savepoint < savepoint-demo.sql      # instead of php artisan migrate
unzip savepoint-media.zip -d storage/app/public
unzip savepoint-trailers.zip -d storage/app/public   # optional
php artisan serve
```

Demo login: `user1@example.test` / `password`. You can also register new accounts.

## Media files

Images, hover clips and trailers (`storage/app/public`) are **not** in the repository because of their size.
Trailers are downloaded with `yt-dlp` into `storage/app/public/trailers/<slug>.mp4`; Persian subtitles go next to them as `<slug>.fa.vtt`.

## Project structure

```
app/Http/Controllers/     controllers (articles, opinions, comments, ...)
resources/views/          Blade views and components
database/migrations/      schema
database/content/         long-form article sources (HTML)
public/images/            site and article images
```

## License

MIT, see [LICENSE](LICENSE).
