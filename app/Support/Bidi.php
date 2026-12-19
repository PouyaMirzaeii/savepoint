<?php

namespace App\Support;

use Illuminate\Support\HtmlString;

/**
 * Helpers for titles that mix Persian and Latin text (e.g. "Lies of P؛ پینوکیو ...").
 */
class Bidi
{
    /** A run of Latin words/numbers, e.g. "Silent Hill 2 Remake", "Souls-like", "X|S". */
    private const LATIN_RUN = '/([A-Za-z0-9](?:[A-Za-z0-9 .:\'’&|+\/#-]*[A-Za-z0-9])?)/u';

    /** rtl if the text contains any Arabic-script letter, otherwise ltr. */
    public static function dir(?string $text): string
    {
        return preg_match('/\p{Arabic}/u', (string) $text) ? 'rtl' : 'ltr';
    }

    /** Escapes the text and isolates every Latin run in <bdi dir="ltr"> so mixed titles read in the right order. */
    public static function isolate(?string $text): HtmlString
    {
        $text = trim((string) $text);
        $parts = preg_split(self::LATIN_RUN, $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);

        if ($parts === false) {
            return new HtmlString(e($text));
        }

        $html = '';
        foreach ($parts as $part) {
            $html .= preg_match('/^[A-Za-z0-9]/', $part)
                ? '<bdi dir="ltr">'.e($part).'</bdi>'
                : e($part);
        }

        return new HtmlString($html);
    }
}
