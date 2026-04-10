<?php

namespace App\Services\Admin\Cms\Text;

use DOMDocument;
use DOMElement;
use DOMNode;

final class CmsTextSanitizer
{
    /** @var array<string, string[]> */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'target', 'rel'],
        'p' => [],
        'br' => [],
        'strong' => [],
        'b' => [],
        'em' => [],
        'i' => [],
        'u' => [],
        'ul' => [],
        'ol' => [],
        'li' => [],
        'span' => [],
        'small' => [],
    ];

    // Sanitizes one CMS text value into the limited HTML the CMS allows to store. //
    public static function sanitize(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (!self::containsHtml($trimmed)) {
            return $trimmed;
        }

        if (!class_exists(DOMDocument::class)) {
            return trim(strip_tags($trimmed, self::allowedTagsString()));
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $wrappedHtml = '<div>' . $trimmed . '</div>';

        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="utf-8" ?>' . $wrappedHtml, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $root = $document->documentElement;

        if ($root instanceof DOMElement) {
            self::sanitizeNode($root);

            return trim(self::innerHtml($root));
        }

        return trim(strip_tags($trimmed, self::allowedTagsString()));
    }

    // Renders one stored CMS value as safe HTML and preserves plain-text line breaks. //
    public static function render(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (!self::containsHtml($trimmed)) {
            return nl2br(htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8'));
        }

        return self::sanitize($trimmed);
    }

    // Converts one stored CMS value into plain text so cards and compact UI blocks stay tag-free. //
    public static function toPlainText(string $value): string
    {
        return trim(html_entity_decode(strip_tags(self::sanitize($value)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    // Detects whether the supplied CMS value already contains HTML tags. //
    private static function containsHtml(string $value): bool
    {
        return $value !== strip_tags($value);
    }

    // Walks one DOM node tree and removes unsupported tags and attributes. //
    private static function sanitizeNode(DOMNode $node): void
    {
        for ($child = $node->firstChild; $child !== null; $child = $nextSibling) {
            $nextSibling = $child->nextSibling;

            if ($child instanceof DOMElement) {
                if (!self::isAllowedTag($child->tagName)) {
                    self::unwrapNode($child);
                    continue;
                }

                self::sanitizeAttributes($child);
                self::sanitizeNode($child);
            }
        }
    }

    // Removes unsupported attributes from one allowed HTML element. //
    private static function sanitizeAttributes(DOMElement $element): void
    {
        $tagName = strtolower($element->tagName);
        $allowedAttributes = self::ALLOWED_ATTRIBUTES[$tagName] ?? [];

        for ($index = $element->attributes->length - 1; $index >= 0; $index--) {
            $attribute = $element->attributes->item($index);

            if ($attribute === null) {
                continue;
            }

            if (!in_array(strtolower($attribute->nodeName), $allowedAttributes, true)) {
                $element->removeAttributeNode($attribute);
            }
        }

        if ($tagName === 'a') {
            self::sanitizeAnchor($element);
        }
    }

    // Normalizes one anchor element so only safe link targets are kept. //
    private static function sanitizeAnchor(DOMElement $element): void
    {
        $href = trim($element->getAttribute('href'));

        if ($href === '' || !preg_match('/^(https?:|mailto:|tel:|\/|#)/i', $href)) {
            $element->removeAttribute('href');
        }

        $target = trim($element->getAttribute('target'));

        if ($target !== '' && strtolower($target) !== '_blank') {
            $element->removeAttribute('target');
        }

        if (strtolower($element->getAttribute('target')) === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        } else {
            $element->removeAttribute('rel');
        }
    }

    // Replaces one unsupported element with its children so safe nested content survives. //
    private static function unwrapNode(DOMElement $element): void
    {
        $parent = $element->parentNode;

        if ($parent === null) {
            return;
        }

        while ($element->firstChild !== null) {
            $parent->insertBefore($element->firstChild, $element);
        }

        $parent->removeChild($element);
    }

    // Builds the HTML body of one DOM wrapper element. //
    private static function innerHtml(DOMElement $element): string
    {
        $html = '';

        foreach ($element->childNodes as $childNode) {
            $html .= $element->ownerDocument?->saveHTML($childNode) ?? '';
        }

        return $html;
    }

    // Checks whether the requested HTML tag belongs to the CMS allow-list. //
    private static function isAllowedTag(string $tagName): bool
    {
        return array_key_exists(strtolower($tagName), self::ALLOWED_ATTRIBUTES);
    }

    // Builds the strip-tags allow-list used when DOMDocument is unavailable. //
    private static function allowedTagsString(): string
    {
        return '<' . implode('><', array_keys(self::ALLOWED_ATTRIBUTES)) . '>';
    }
}

