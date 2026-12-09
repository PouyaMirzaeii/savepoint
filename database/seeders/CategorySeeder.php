<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['reviews', 'نقد و بررسی بازی', 'Game Reviews', '#8b5cf6', 'star'],
            ['news', 'اخبار گیم', 'Gaming News', '#f43f5e', 'newspaper'],
            ['lore', 'داستان و لور', 'Story & Lore', '#a78bfa', 'book-open'],
            ['analysis', 'تحلیل بازی', 'Game Analysis', '#38bdf8', 'scan-search'],
            ['guides', 'راهنما و آموزش', 'Guides & Tutorials', '#34d399', 'compass'],
            ['industry', 'صنعت بازی', 'Industry', '#fbbf24', 'building-2'],
            ['retro', 'بازی‌های رترو', 'Retro Gaming', '#fb923c', 'gamepad-2'],
            ['opinion', 'یادداشت و دیدگاه', 'Opinion & Editorial', '#e879f9', 'pen-line'],
        ];

        foreach ($categories as $i => [$slug, $name, $description, $color, $icon]) {
            Category::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'description' => $description,
                    'color' => $color,
                    'icon' => $icon,
                    'sort_order' => $i,
                ],
            );
        }
    }
}
