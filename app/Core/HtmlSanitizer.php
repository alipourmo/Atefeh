<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Whitelist HTML sanitizer for rich body content (articles, news, pages).
 * Removes scripts, event handlers, dangerous URLs and unknown tags.
 * Used both when saving (admin input) and defensively before rendering.
 */
final class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'hr', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's', 'mark', 'small',
        'ul', 'ol', 'li', 'dl', 'dt', 'dd',
        'blockquote', 'cite', 'q', 'abbr',
        'a', 'img',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
        'figure', 'figcaption', 'pre', 'code', 'div', 'span', 'sub', 'sup',
    ];

    private const ALLOWED_ATTRS = [
        'a' => ['href', 'title', 'rel', 'target'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'loading'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan', 'scope'],
        '*' => ['class', 'id', 'dir', 'lang'],
    ];

    public static function clean(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $html = preg_replace('#<\s*(script|style|iframe|object|embed|form|input|button|select|textarea|link|meta|base|svg|math)\b[^>]*>.*?<\s*/\s*\1\s*>#is', '', $html) ?? $html;
        $html = preg_replace('#<\s*(script|style|iframe|object|embed|form|input|button|select|textarea|link|meta|base|svg|math)\b[^>]*/?>#is', '', $html) ?? $html;
        // Strip on* handlers
        $html = preg_replace('/\son[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html) ?? $html;
        // Strip javascript:/data:text URLs
        $html = preg_replace('/\s(href|src)\s*=\s*("|\'|\s)*\s*(javascript|data\s*:\s*text|vbscript)[^"\']*\2/i', ' $1="#"', $html) ?? $html;

        $doc = new \DOMDocument();
        $prev = libxml_use_internal_errors(true);
        // Wrap to ensure a single root
        $wrapped = '<?xml encoding="utf-8"?><div id="root">' . $html . '</div>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('root');
        if ($root === null) {
            return '';
        }

        self::walk($root);

        $out = '';
        foreach (iterator_to_array($root->childNodes) as $child) {
            $out .= $doc->saveHTML($child);
        }
        return trim($out);
    }

    private static function walk(\DOMElement $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof \DOMElement) {
                $tag = strtolower($child->tagName);
                if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                    // Unwrap: keep children, drop the element itself
                    while ($child->firstChild !== null) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }
                self::cleanAttributes($child, $tag);
                self::walk($child);
            } elseif ($child instanceof \DOMComment) {
                $node->removeChild($child);
            }
        }
    }

    private static function cleanAttributes(\DOMElement $el, string $tag): void
    {
        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $allowed = self::ALLOWED_ATTRS[$tag] ?? [];
            $global = self::ALLOWED_ATTRS['*'] ?? [];
            if (!in_array($name, $allowed, true) && !in_array($name, $global, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }
            $value = $attr->value;
            if (in_array($name, ['href', 'src'], true)) {
                $v = trim($value);
                if (preg_match('/^(javascript|vbscript|data)\s*:/i', $v)) {
                    $el->removeAttribute($attr->name);
                    continue;
                }
                if ($name === 'href' && str_starts_with($v, '#')) {
                    // ok
                } elseif (!preg_match('#^(https?:)?//#i', $v) && !str_starts_with($v, '/') && !str_starts_with($v, 'mailto:') && !str_starts_with($v, 'tel:') && !preg_match('#^assets/#', $v) && !preg_match('#^uploads/#', $v)) {
                    // relative links must stay inside the site
                    $el->setAttribute($name, '#');
                }
            }
            if ($name === 'target') {
                $el->setAttribute('rel', 'noopener noreferrer');
            }
        }
    }
}
