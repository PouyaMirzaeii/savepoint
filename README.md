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
- **Comments** on articles with one-level replies, plus likes and bookmarks
- **Trailer player**: playback speed, resizable player, download, WebVTT subtitle support
- **RTL-first UI** (Persian / English), dark and light themes

## Tech stack

Laravel 13 · PHP 8.3+ · Blade · Alpine.js · Tailwind CSS 3 · Vite · MariaDB/MySQL

## Requirements

**Functional**

- Publish and read articles, news and game reviews, grouped by category and tags, with search
- Game catalogue with per-game pages and review scores
- Registered users can comment, like and bookmark articles, vote in polls, and take part in community discussions
- Role-based access: admin, editor and regular user (editors manage only their own content)
- Management area for creating and editing articles and polls
- Contact form, email verification and password reset

**Non-functional**

- RTL-first interface (Persian / English), responsive layout, dark and light themes
- Security: CSRF protection, hashed passwords, server-side validation, role checks on admin routes
- Performance: denormalised counters (likes, comments, views) and generated reading time
- Maintainability: standard Laravel structure (migrations, Eloquent models, Blade views), soft deletes for articles

## Use cases

| Actor | Use cases |
|-------|-----------|
| **Visitor** | Browse home, news, reviews and the game catalogue; read articles; search; filter by category; read community discussions and poll results; send a contact message; switch language; register / log in |
| **User** (registered) | Everything a visitor can do, plus: comment on and reply to comments on articles, like and bookmark articles, vote in polls, start community discussions, reply to and like discussions, edit profile, verify email, reset password |
| **Editor** | Enter the management area; create, edit and delete **their own** articles and polls |
| **Admin** | Everything an editor can do, for **all** authors' articles and polls |

> Roles in the database: `admin`, `editor`, `user`. Banned users (`users.is_banned`) cannot vote in polls or post in discussions; the flag is set directly in the database. Game ratings and comment likes exist in the schema but are not exposed in the UI yet.

## Database design (ERD)

Simplified: only the key columns are shown. The full schema is in `database/migrations/`.

### Content and games

```mermaid
erDiagram
    ROLES ||--o{ USERS : "has"
    USERS ||--o{ ARTICLES : "writes"
    CATEGORIES ||--o{ ARTICLES : "groups"
    GAMES |o--o{ ARTICLES : "is about"
    ARTICLES }o--o{ TAGS : "tagged with"
    ARTICLES ||--o| GAME_REVIEWS : "has score"
    GAMES ||--o{ GAME_REVIEWS : "reviewed in"
    GAMES ||--o{ GAME_RATINGS : "rated by"
    USERS ||--o{ GAME_RATINGS : "rates"

    ROLES {
        bigint id PK
        string slug
    }
    USERS {
        bigint id PK
        bigint role_id FK
        string name
        string email
        boolean is_banned
    }
    ARTICLES {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        bigint game_id FK
        string title
        string slug
        string status
        timestamp published_at
    }
    CATEGORIES {
        bigint id PK
        string name
    }
    TAGS {
        bigint id PK
        string name
    }
    GAMES {
        bigint id PK
        string title
        string developer
        date release_date
    }
    GAME_REVIEWS {
        bigint id PK
        bigint article_id FK
        bigint game_id FK
        decimal score
    }
    GAME_RATINGS {
        bigint id PK
        bigint game_id FK
        bigint user_id FK
        tinyint rating
    }
```

### Comments, likes and bookmarks

```mermaid
erDiagram
    USERS ||--o{ COMMENTS : "posts"
    ARTICLES ||--o{ COMMENTS : "has"
    COMMENTS |o--o{ COMMENTS : "replies to"
    ARTICLES ||--o{ ARTICLE_LIKES : "receives"
    USERS ||--o{ ARTICLE_LIKES : "gives"
    ARTICLES ||--o{ BOOKMARKS : "saved in"
    USERS ||--o{ BOOKMARKS : "saves"
    COMMENTS ||--o{ COMMENT_LIKES : "receives"
    USERS ||--o{ COMMENT_LIKES : "gives"

    USERS {
        bigint id PK
        string name
    }
    ARTICLES {
        bigint id PK
        string title
    }
    COMMENTS {
        bigint id PK
        bigint article_id FK
        bigint user_id FK
        bigint parent_id FK
        text body
    }
    ARTICLE_LIKES {
        bigint article_id FK
        bigint user_id FK
    }
    BOOKMARKS {
        bigint article_id FK
        bigint user_id FK
    }
    COMMENT_LIKES {
        bigint comment_id FK
        bigint user_id FK
    }
```

### Polls and community discussions

```mermaid
erDiagram
    USERS ||--o{ POLLS : "creates"
    POLLS ||--o{ POLL_OPTIONS : "offers"
    POLL_OPTIONS ||--o{ POLL_VOTES : "chosen in"
    USERS ||--o{ POLL_VOTES : "casts"
    DISCUSSION_CATEGORIES ||--o{ DISCUSSIONS : "groups"
    USERS ||--o{ DISCUSSIONS : "starts"
    DISCUSSIONS ||--o{ DISCUSSION_REPLIES : "has"
    USERS ||--o{ DISCUSSION_REPLIES : "writes"
    DISCUSSIONS ||--o{ DISCUSSION_LIKES : "receives"
    USERS ||--o{ DISCUSSION_LIKES : "gives"

    USERS {
        bigint id PK
        string name
    }
    POLLS {
        bigint id PK
        bigint user_id FK
        string question
        boolean is_active
    }
    POLL_OPTIONS {
        bigint id PK
        bigint poll_id FK
        string label
    }
    POLL_VOTES {
        bigint poll_option_id FK
        bigint user_id FK
    }
    DISCUSSION_CATEGORIES {
        bigint id PK
        string name
    }
    DISCUSSIONS {
        bigint id PK
        bigint user_id FK
        bigint discussion_category_id FK
        string title
    }
    DISCUSSION_REPLIES {
        bigint id PK
        bigint discussion_id FK
        bigint user_id FK
        text body
    }
    DISCUSSION_LIKES {
        bigint discussion_id FK
        bigint user_id FK
    }
```

`article_tag` is the pivot table of the many-to-many relation between articles and tags. Standalone tables (`media`, `contact_messages`, `newsletter_subscribers`) and framework tables (cache, jobs, sessions, migrations) are omitted.

## Getting started

Requirements: PHP 8.3+, Composer, Node.js 20+, MariaDB or MySQL.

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
