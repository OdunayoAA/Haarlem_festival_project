<?php

namespace App\ViewModels\Homepage;

use App\Models\Database\Content\Page;

final class HomepagePageViewModel
{
    public function __construct(
        public readonly Page $page,
        public readonly string $title,
        public readonly string $css = '/css/homepage/index.css',
        public readonly string $mainClass = 'homepage',
        public readonly string $viewFolder = 'home',
        public readonly array $sections = [],
    ) {}

    // This wraps the shared homepage page data in the homepage viewmodel required by the view layer. //
    public static function fromPage(Page $page): self
    {
        return new self(
            page: $page,
            title: trim((string) ($page->title ?? '')) !== '' ? (string) $page->title : 'Haarlem Festival',
            sections: $page->sections,
        );
    }
}
