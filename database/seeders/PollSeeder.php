<?php

namespace Database\Seeders;

use App\Models\Poll;
use App\Models\User;
use Illuminate\Database\Seeder;

class PollSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::orderBy('id')->first();

        if (! $user || Poll::exists()) {
            return;
        }

        $polls = [
            [true, 'منتظر کدام بازی هستید؟', 'یکی را انتخاب کنید.', ['GTA 6', 'The Witcher 4', 'The Elder Scrolls VI', 'Resident Evil Requiem']],
            [false, 'بهترین بازی نقش‌آفرینی؟', 'نظرسنجی بسته‌شده.', ['Clair Obscur: Expedition 33', 'Baldur\'s Gate 3', 'Elden Ring']],
        ];

        foreach ($polls as [$active, $question, $description, $options]) {
            $poll = Poll::create([
                'user_id' => $user->id,
                'question' => $question,
                'description' => $description,
                'is_active' => $active,
            ]);

            foreach ($options as $i => $label) {
                $poll->options()->create(['label' => $label, 'sort_order' => $i]);
            }
        }
    }
}
