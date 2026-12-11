<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Allow-list HTML sanitizer for article bodies. Unknown tags are unwrapped,
 * dangerous tags are removed with their content, and only a few attributes
 * with safe URL schemes survive.
 */
class HtmlSanitizer
{
    private const ALLOWED = [
        'p', 'h2', 'h3', 'h4', 'ul', 'ol', 'li', 'blockquote', 'strong', 'b', 'em', 'i', 'u',
        'a', 'br', 'hr', 'code', 'pre', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    private const REMOVE_WITH_CONTENT = [
        'script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea',
        'select', 'svg', 'math', 'link', 'meta', 'noscript', 'template', 'base', 'title', 'head',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementsByTagName('div')->item(0);

        if (! $root) {
            return '';
        }

        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    private static function walk(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if ($node->nodeType === XML_COMMENT_NODE || $node->nodeType === XML_PI_NODE) {
                $parent->removeChild($node);

                continue;
            }

            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->nodeName);

            if (in_array($tag, self::REMOVE_WITH_CONTENT, true)) {
                $parent->removeChild($node);

                continue;
            }

            self::walk($node);

            if (! in_array($tag, self::ALLOWED, true)) {
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::cleanAttributes($node, $tag);

            if ($tag === 'img' && ! $node->hasAttribute('src')) {
                $parent->removeChild($node);
            }
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $keep = match ($tag) {
            'a' => ['href', 'title'],
            'img' => ['src', 'alt'],
            'td', 'th' => ['colspan', 'rowspan'],
            default => [],
        };

        foreach (iterator_to_array($el->attributes) as $attr) {
            if (! in_array(strtolower($attr->name), $keep, true)) {
                $el->removeAttribute($attr->name);
            }
        }

        foreach (['href', 'src'] as $name) {
            if ($el->hasAttribute($name) && ! self::safeUrl($el->getAttribute($name), $name === 'src')) {
                $el->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $el->hasAttribute('href')) {
            $el->setAttribute('rel', 'nofollow noopener noreferrer');
        }

        if ($tag === 'img') {
            $el->setAttribute('loading', 'lazy');
        }
    }

    private static function safeUrl(string $url, bool $isImage): bool
    {
        $url = trim($url);

        $pattern = $isImage ? '#^(https?://|/(?!/))#i' : '#^(https?://|mailto:|/(?!/)|\#)#i';

        return (bool) preg_match($pattern, $url);
    }
}
