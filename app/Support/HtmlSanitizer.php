<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Small allow-list HTML sanitiser for the rich-text editor output (CKEditor 5).
 * Anything not listed is removed (tags are unwrapped, dangerous ones are dropped with their content).
 */
class HtmlSanitizer
{
    /** tag => allowed attributes */
    private const ALLOWED = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'h1' => [], 'h2' => [], 'h3' => [], 'h4' => [], 'h5' => [], 'h6' => [],
        'ul' => [], 'ol' => ['start', 'reversed'], 'li' => [],
        'blockquote' => [], 'hr' => [], 'code' => [], 'pre' => [], 'sub' => [], 'sup' => [], 'span' => [],
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'srcset', 'sizes'],
        'figure' => ['class'], 'figcaption' => [],
        'table' => [], 'thead' => [], 'tbody' => [], 'tfoot' => [], 'tr' => [],
        'th' => ['colspan', 'rowspan', 'scope'], 'td' => ['colspan', 'rowspan'],
        'oembed' => ['url'],
    ];

    /** removed together with everything inside them */
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'link', 'meta', 'base', 'svg', 'math', 'noscript', 'template'];

    private const FIGURE_CLASSES = ['image', 'table', 'media', 'image-style-side', 'image-style-align-left', 'image-style-align-center', 'image-style-align-right', 'image_resized'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $doc->loadHTML('<?xml encoding="UTF-8"><div id="__root">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $doc->getElementById('__root');
        if (! $root) {
            return '';
        }

        self::walk($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $doc->saveHTML($child);
        }

        return trim($out);
    }

    private static function walk(DOMNode $node): void
    {
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::DROP, true)) {
                    $node->removeChild($child);
                    continue;
                }

                self::walk($child);

                if (! array_key_exists($tag, self::ALLOWED)) {
                    // unwrap: keep the (already cleaned) children, drop the tag itself
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                self::cleanAttributes($child, $tag);
            } elseif ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE || $child->nodeType === XML_CDATA_SECTION_NODE) {
                $node->removeChild($child);
            }
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $allowed = self::ALLOWED[$tag];

        foreach (iterator_to_array($el->attributes) as $attr) {
            $name = strtolower($attr->name);
            $value = $attr->value;

            if (! in_array($name, $allowed, true)) {
                $el->removeAttribute($attr->name);
                continue;
            }

            if (in_array($name, ['href', 'src', 'url'], true) && ! self::safeUrl($value, $name === 'src')) {
                $el->removeAttribute($attr->name);
            }
            if ($name === 'srcset') {
                $el->removeAttribute($attr->name); // not worth parsing; src is kept
            }
        }

        if ($tag === 'a') {
            if ($el->getAttribute('target') === '_blank') {
                $el->setAttribute('rel', 'noopener noreferrer');
            } else {
                $el->removeAttribute('target');
            }
        }

        if ($tag === 'figure') {
            $classes = array_values(array_intersect(preg_split('/\s+/', trim($el->getAttribute('class'))) ?: [], self::FIGURE_CLASSES));
            $classes ? $el->setAttribute('class', implode(' ', $classes)) : $el->removeAttribute('class');
        }
    }

    private static function safeUrl(string $url, bool $isImage): bool
    {
        $url = trim(preg_replace('/[\x00-\x20\x7f]+/', '', $url) ?? '');
        if ($url === '') {
            return false;
        }
        if (preg_match('#^(https?:)?//#i', $url) || str_starts_with($url, '/') || str_starts_with($url, '#') || str_starts_with($url, '?')) {
            return true;
        }
        if (preg_match('/^(mailto|tel):/i', $url)) {
            return ! $isImage;
        }

        // relative path (no scheme) is fine; anything with a scheme (javascript:, data:, vbscript: ...) is not
        return ! preg_match('/^[a-z][a-z0-9+.\-]*:/i', $url);
    }
}
