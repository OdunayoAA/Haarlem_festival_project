<?php

use App\Models\Database\Content\PageSection;

if (!function_exists('homeSectionPayload')) {
    // This decodes one structured homepage section payload. //
    function homeSectionPayload(PageSection $section): array
    {
        $text = trim((string) ($section->content ?? ''));

        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }

        $decoded = json_decode($text, true);

        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('homeSectionText')) {
    // This returns one trimmed payload value for homepage section rendering. //
    function homeSectionText(array $payload, string $key): string
    {
        return is_string($payload[$key] ?? null) ? trim((string) $payload[$key]) : '';
    }
}

if (!function_exists('homeSectionImagePath')) {
    // This returns one homepage image path when the DB already stores a renderable public URL. //
    function homeSectionImagePath(?string $path): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            return '';
        }

        if (
            str_starts_with($value, '/')
            || str_starts_with($value, 'http://')
            || str_starts_with($value, 'https://')
            || str_starts_with($value, '//')
            || str_starts_with($value, 'data:')
        ) {
            return $value;
        }

        return '';
    }
}

if (!function_exists('homeFindFirstSection')) {
    // This finds the first homepage section with the requested type. //
    function homeFindFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if (($section->sectionType ?? '') === $sectionType) {
                return $section;
            }
        }

        return null;
    }
}

if (!function_exists('homeVisibleSectionsByType')) {
    // This returns the homepage sections for the requested ordered types. //
    function homeVisibleSectionsByType(array $sections, array $types): array
    {
        $ordered = [];

        foreach ($types as $type) {
            $section = homeFindFirstSection($sections, $type);
            if ($section !== null) {
                $ordered[] = $section;
            }
        }

        return $ordered;
    }
}

if (!function_exists('homeLocationTagSlug')) {
    // This normalizes one location filter label into a stable DOM token. //
    function homeLocationTagSlug(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';

        return trim($slug, '-');
    }
}
