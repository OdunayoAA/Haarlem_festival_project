<?php

namespace App\ViewModels\Admin\Pages;

use App\Enum\CmsPageType;
use App\Models\Page;

final class PageListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly string $eventId,
        public readonly string $pageType,
        public readonly int $sectionsCount,
        public readonly bool $isDeletable,
    ) {}

    // Maps one shared page model into the page-library card viewmodel.
    public static function fromPage(Page $page): self
    {
        return new self(
            id: $page->id ?? 0,
            title: $page->title ?? '',
            slug: $page->slug ?? '',
            eventType: $page->eventType,
            eventId: $page->event_id !== null ? (string) $page->event_id : '',
            pageType: self::detectPageType($page),
            sectionsCount: count($page->sections),
            isDeletable: $page->pageDefinitionCode !== 'fixed-home',
        );
    }

    // Detects the page type label used by the admin page library filters.
    private static function detectPageType(Page $page): string
    {
        if ($page->pageDefinitionCode === 'fixed-home') {
            return CmsPageType::Fixed->value;
        }

        if (str_starts_with($page->pageDefinitionCode, 'landing-')) {
            return CmsPageType::Landing->value;
        }

        if (str_starts_with($page->pageDefinitionCode, 'detail-')) {
            return CmsPageType::EventDetail->value;
        }

        return CmsPageType::Fixed->value;
    }
}
