<?php

namespace App\Models;

/**
 * Read-model for Story CMS content.
 *
 * Holds the Story page metadata and all section field values that drive:
 * - public Story homepage
 * - public Story detail page
 * - admin Story edit screens
 */
final class Story
{
    /**
     * Section content indexed by section key (e.g. hero, about, detail_top).
     *
     * @param array<string,array{section:CmsSection,fields:array<string,mixed>}> $sections
     */
    public function __construct(
        /** Story CMS page metadata for the Story event. */
        public ?CmsPage $page,
        /** Raw section payloads containing section metadata + field map. */
        public array $sections = []
    ) {}

    /**
     * Returns one full section payload by section key.
     *
     * @return array{section:CmsSection,fields:array<string,mixed>}|null
     */
    public function section(string $sectionKey): ?array
    {
        return $this->sections[$sectionKey] ?? null;
    }

    /**
     * Returns a single field value from a section with a fallback default.
     */
    public function field(string $sectionKey, string $fieldKey, mixed $defaultValue = null): mixed
    {
        return $this->sections[$sectionKey]['fields'][$fieldKey] ?? $defaultValue;
    }

    /**
     * Convenience helper for text fields:
     * - resolves field value
     * - casts to string
     * - trims whitespace
     * - falls back to default when empty/null
     */
    public function text(string $sectionKey, string $fieldKey, string $defaultValue = ''): string
    {
        $value = $this->field($sectionKey, $fieldKey, $defaultValue);
        if ($value === null) {
            return $defaultValue;
        }

        $textValue = trim((string)$value);
        return $textValue === '' ? $defaultValue : $textValue;
    }
}
