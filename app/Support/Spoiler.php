<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

class Spoiler
{
    /** متن را escape می‌کند و ||متن|| را به اسپویل کلیک‌شدنی تبدیل می‌کند. */
    public static function render(?string $text): HtmlString
    {
        $safe = e($text ?? '');
        $html = preg_replace(
            '/\|\|(.+?)\|\|/su',
            '<span class="sp" tabindex="0" role="button" title="اسپویل؛ برای دیدن کلیک کن">$1</span>',
            $safe
        );

        return new HtmlString($html ?? $safe);
    }
}
