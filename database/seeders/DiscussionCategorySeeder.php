<?php

namespace Database\Seeders;

use App\Models\DiscussionCategory;
use Illuminate\Database\Seeder;

class DiscussionCategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['general', 'گفتگوی عمومی', 'هر چیزی درباره بازی'],
            ['recommendations', 'پیشنهاد بازی', 'دنبال بازی بعدی‌تان هستید؟'],
            ['soulsborne', 'سولزبورن', 'الدن رینگ، بلادبورن، دارک سولز و بقیه'],
            ['pc-hardware', 'پی‌سی و سخت‌افزار', 'قطعات، تنظیمات و عملکرد'],
            ['console', 'کنسول', 'پلی‌استیشن، ایکس‌باکس و نینتندو'],
            ['help', 'کمک و راهنمایی', 'گیر کرده‌اید؟ بپرسید'],
        ];

        foreach ($items as $i => [$slug, $name, $description]) {
            DiscussionCategory::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $description, 'sort_order' => $i]
            );
        }
    }
}
