<?php

namespace App\ViewModels\Admin\Homepage;

use App\Models\Admin\Content\EditablePageState;
use App\ViewModels\Admin\Content\FixedPageSectionViewModel;

final class HomepageAdminViewModel
{
    /**
     * @param FixedPageSectionViewModel[] $sections
     */
    public function __construct(
        public readonly string $heading,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $backLabel,
        public readonly string $formError,
        public readonly array $sections,
    ) {}

    // Builds the homepage CMS editor viewmodel from the fixed page state. //
    public static function fromState(EditablePageState $state): self
    {
        return new self(
            heading: 'Edit Homepage',
            title: trim((string) ($state->page->title ?? '')),
            slug: trim((string) ($state->page->slug ?? '')),
            formAction: '/admin/homepage',
            backUrl: '/admin/cms',
            backLabel: 'Back to Dashboard',
            formError: $state->formError,
            sections: self::sections($state->sections),
        );
    }

    // Builds the render-ready fixed section rows. //
    private static function sections(array $sections): array
    {
        $items = [];

        foreach ($sections as $index => $section) {
            $items[] = FixedPageSectionViewModel::fromInput($section, $index);
        }

        return $items;
    }
}
