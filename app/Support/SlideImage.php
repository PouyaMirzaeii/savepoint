<?php

namespace App\Support;

use App\Models\Article;

class SlideImage
{
    public const MIN_WIDTH = 1100;

    /** بهترین عکس افقی و باکیفیت برای اسلایدر: کاور مقاله، بعد کاور بازی، بعد عکس‌های shots */
    public static function pick(Article $a): ?array
    {
        $c = array_values(array_filter([$a->cover_image, $a->game?->cover_image]));
        $dirs = ['shots/'.$a->slug, 'articles/reviews/'.$a->slug, 'articles/'.$a->slug];
        if ($a->game?->slug) {
            $dirs[] = 'shots/'.$a->game->slug;
            $dirs[] = 'articles/reviews/'.$a->game->slug;
        }
        foreach ($dirs as $d) {
            $files = glob(storage_path('app/public/'.$d.'/*.{jpg,jpeg,png,webp}'), GLOB_BRACE) ?: [];
            sort($files, SORT_NATURAL);
            foreach ($files as $f) {
                $c[] = $d.'/'.basename($f);
            }
        }
        foreach ($c as $rel) {
            $p = storage_path('app/public/'.$rel);
            if (! is_file($p)) continue;
            [$w, $h] = (@getimagesize($p) ?: [0, 0]);
            if ($w >= self::MIN_WIDTH && $h > 0 && $w / $h >= 1.5) {
                return ['path' => $rel, 'width' => $w];
            }
        }
        return null;
    }
}
