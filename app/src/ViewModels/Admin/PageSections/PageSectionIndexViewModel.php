<?php

namespace App\ViewModels\Admin\PageSections;

use App\Models\Page;

final class PageSectionIndexViewModel
{
    /**
     * @param PageSectionListItemViewModel[] $sectionItems
     */
    public function __construct(
        public readonly int $pageId,
        public readonly string $pageTitle,
        public readonly array $sectionItems,
        public readonly string $title = 'Page Sections - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    // Builds the page-sections index viewmodel from the shared page and its loaded sections.
    public static function fromPage(Page $page, string $pageTitle): self
    {
        $sectionItems = array_map(
            static fn($section): PageSectionListItemViewModel => PageSectionListItemViewModel::fromSection($section),
            $page->sections
        );

        return new self(
            pageId: (int) ($page->id ?? 0),
            pageTitle: $pageTitle,
            sectionItems: $sectionItems,
        );
    }
}
