<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Page;

final class CmsSectionContextMapper
{
    // Keeps the selected section type inside the allowed options for the current page context.
    public function resolveSelectedSectionType(array $sectionTypeOptions, ?string $requestedSectionType, string $fallback): string
    {
        $selectedSectionType = trim((string) $requestedSectionType);

        if ($selectedSectionType !== '' && in_array($selectedSectionType, $sectionTypeOptions, true)) {
            return $selectedSectionType;
        }

        if (in_array($fallback, $sectionTypeOptions, true)) {
            return $fallback;
        }

        return $sectionTypeOptions[0] ?? $fallback;
    }

    // Detects the current shared page context used to choose generic section schemas.
    public function resolvePageContext(Page $page): string
    {
        $slug = strtolower(trim((string) ($page->slug ?? '')));
        $eventType = strtolower(trim((string) $page->eventType));
        $hasEvent = $page->event_id !== null;

        if ($slug === 'home' || ($slug === '' && !$hasEvent && $eventType === '')) {
            return 'home';
        }
        if ($eventType === 'stories') {
            return $hasEvent ? 'stories_detail' : 'stories_landing';
        }
        if ($eventType === 'jazz') {
            return $hasEvent ? 'jazz_detail' : 'jazz_landing';
        }
        if ($eventType === 'yummy') {
            return $hasEvent ? 'yummy_detail' : 'yummy_landing';
        }
        if ($eventType === 'dance') {
            return $hasEvent ? 'dance_detail' : 'dance_landing';
        }
        if ($eventType === 'history') {
            return $hasEvent ? 'history_detail' : 'history_landing';
        }

        return 'generic';
    }
}