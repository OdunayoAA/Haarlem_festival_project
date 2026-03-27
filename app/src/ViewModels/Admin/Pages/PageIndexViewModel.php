<?php

namespace App\ViewModels\Admin\Pages;

use App\Enum\CmsPageType;
use App\Models\Page;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class PageIndexViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param AdminSelectOptionViewModel[] $pageTypeOptions
     * @param PageListItemViewModel[] $fixedPageItems
     * @param PageListItemViewModel[] $landingPageItems
     */
    public function __construct(
        public readonly array $eventTypeOptions,
        public readonly array $pageTypeOptions,
        public readonly array $fixedPageItems,
        public readonly array $landingPageItems,
        public readonly string $selectedEventType,
        public readonly string $selectedPageType,
        public readonly int $totalPages,
        public readonly string $title = 'All Pages - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    /**
     * @param Page[] $pages
     */
    // Builds the shared page library viewmodel from DB-backed pages and the current filters.
    public static function fromPages(array $pages, string $selectedEventType, string $selectedPageType): self
    {
        $pageItems = array_map(
            static fn(Page $page): PageListItemViewModel => PageListItemViewModel::fromPage($page),
            array_values(array_filter(
                $pages,
                static fn(Page $page): bool => $page->event_id === null && !str_starts_with($page->pageDefinitionCode, 'detail-')
            ))
        );

        $filteredItems = array_values(array_filter(
            $pageItems,
            static fn(PageListItemViewModel $page): bool => self::matchesFilters(
                $page,
                $selectedEventType,
                $selectedPageType,
            )
        ));

        $landingPageItems = array_values(array_filter(
            $filteredItems,
            static fn(PageListItemViewModel $page): bool => $page->eventType !== ''
        ));
        $fixedPageItems = array_values(array_filter(
            $filteredItems,
            static fn(PageListItemViewModel $page): bool => $page->eventType === ''
        ));

        return new self(
            eventTypeOptions: self::buildEventTypeOptions($pageItems, $selectedEventType),
            pageTypeOptions: self::buildPageTypeOptions($selectedPageType),
            fixedPageItems: $fixedPageItems,
            landingPageItems: $landingPageItems,
            selectedEventType: $selectedEventType,
            selectedPageType: $selectedPageType,
            totalPages: count($filteredItems),
        );
    }

    // Builds the empty page-library state used when the shared CMS page query fails.
    public static function empty(string $selectedEventType, string $selectedPageType): self
    {
        return new self(
            eventTypeOptions: [new AdminSelectOptionViewModel('', 'All event types', $selectedEventType === '')],
            pageTypeOptions: self::buildPageTypeOptions($selectedPageType),
            fixedPageItems: [],
            landingPageItems: [],
            selectedEventType: $selectedEventType,
            selectedPageType: $selectedPageType,
            totalPages: 0,
        );
    }

    /**
     * @param PageListItemViewModel[] $items
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed event type filter choices for the page library.
    private static function buildEventTypeOptions(array $items, string $selectedEventType): array
    {
        $eventTypes = [];

        foreach ($items as $item) {
            $eventType = trim($item->eventType);

            if ($eventType === '' || in_array($eventType, $eventTypes, true)) {
                continue;
            }

            $eventTypes[] = $eventType;
        }

        sort($eventTypes, SORT_NATURAL | SORT_FLAG_CASE);

        $options = [
            new AdminSelectOptionViewModel('', 'All event types', $selectedEventType === ''),
        ];

        foreach ($eventTypes as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $eventType,
                label: $eventType,
                selected: strcasecmp($selectedEventType, $eventType) === 0,
            );
        }

        return $options;
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the page type filter options shown in the page library.
    private static function buildPageTypeOptions(string $selectedPageType): array
    {
        $options = [];

        foreach ([CmsPageType::All, CmsPageType::Fixed, CmsPageType::Landing] as $pageType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $pageType->value,
                label: $pageType->label(),
                selected: $selectedPageType === $pageType->value,
            );
        }

        return $options;
    }

    // Applies the current page-library filters to one page card.
    private static function matchesFilters(
        PageListItemViewModel $page,
        string $selectedEventType,
        string $selectedPageType,
    ): bool {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        if ($selectedPageType !== '' && $selectedPageType !== CmsPageType::All->value && $page->pageType !== $selectedPageType) {
            return false;
        }

        return true;
    }
}
