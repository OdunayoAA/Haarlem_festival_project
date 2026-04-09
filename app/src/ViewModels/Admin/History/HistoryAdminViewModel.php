<?php

namespace App\ViewModels\Admin\History;

use App\Models\Admin\Content\EditablePageState;
use App\ViewModels\Admin\Content\FixedPageSectionViewModel;

final class HistoryAdminViewModel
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

    // Builds one History CMS editor viewmodel from the fixed page state. //
    public static function fromState(EditablePageState $state, string $heading, string $formAction, string $backUrl, string $backLabel): self
    {
        return new self($heading, trim((string) ($state->page->title ?? '')), trim((string) ($state->page->slug ?? '')), $formAction, $backUrl, $backLabel, $state->formError, self::sections($state->sections));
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
