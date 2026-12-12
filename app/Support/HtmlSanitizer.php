<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed semantic HTML tags for WYSIWYG content.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p',
        'br',
        'h2',
        'h3',
        'h4',
        'strong',
        'b',
        'em',
        'i',
        'u',
        's',
        'code',
        'pre',
        'blockquote',
        'ul',
        'ol',
        'li',
        'a',
        'hr',
    ];

    /**
     * Tags that must be stripped completely along with their inner content.
     *
     * @var list<string>
     */
    private const DROP_WITH_CONTENT_TAGS = [
        'script',
        'style',
        'iframe',
        'object',
        'embed',
        'svg',
        'form',
        'input',
        'textarea',
        'button',
        'meta',
        'link',
    ];

    /**
     * Sanitize WYSIWYG HTML content into safe semantic markup.
     */
    public static function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $previousUseErrors = libxml_use_internal_errors(true);

        $document = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<?xml encoding="UTF-8"><div data-sanitizer-root>'.$html.'</div>';
        $document->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);

        $root = $document->getElementsByTagName('div')->item(0);
        if (! $root instanceof DOMElement) {
            return null;
        }

        self::sanitizeChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        $trimmed = trim($output);
        $plain = trim(str_replace("\xc2\xa0", ' ', strip_tags($trimmed)));

        if ($plain === '' && ! str_contains($trimmed, '<hr')) {
            return null;
        }

        return $trimmed;
    }

    /**
     * Recursively sanitize all child nodes of the given DOM node.
     */
    private static function sanitizeChildren(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::DROP_WITH_CONTENT_TAGS, true)) {
                    $parent->removeChild($child);

                    continue;
                }

                self::sanitizeChildren($child);

                if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                    while ($child->firstChild !== null) {
                        $parent->insertBefore($child->firstChild, $child);
                    }

                    $parent->removeChild($child);

                    continue;
                }

                self::sanitizeAttributes($child, $tag);
            } elseif ($child->nodeType === XML_COMMENT_NODE) {
                $parent->removeChild($child);
            }
        }
    }

    /**
     * Strip unsafe attributes from an allowed element.
     */
    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $attributes = [];
        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute->name;
        }

        foreach ($attributes as $name) {
            if ($tag === 'a' && $name === 'href') {
                $href = trim($element->getAttribute('href'));
                if (! self::isSafeUrl($href)) {
                    $element->removeAttribute('href');
                }

                continue;
            }

            if ($tag === 'a' && $name === 'target') {
                if ($element->getAttribute('target') === '_blank') {
                    $element->setAttribute('rel', 'noopener noreferrer');

                    continue;
                }
            }

            if ($tag === 'a' && $name === 'rel') {
                continue;
            }

            $element->removeAttribute($name);
        }
    }

    /**
     * Verify that a link href uses a safe scheme or relative path.
     */
    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto'], true);
    }
}
