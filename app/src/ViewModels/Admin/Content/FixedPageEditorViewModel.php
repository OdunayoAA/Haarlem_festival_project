<?php

namespace App\ViewModels\Admin\Content;

use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Content\EditableSectionInput;

final class FixedPageEditorViewModel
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

    // Builds the render-ready landing editor viewmodel from the typed page state. //
    public static function fromState(EditablePageState $state, string $heading, string $formAction, string $backUrl, string $backLabel): self
    {
        return new self(
            heading: $heading,
            title: trim((string) ($state->page->title ?? '')),
            slug: trim((string) ($state->page->slug ?? '')),
            formAction: $formAction,
            backUrl: $backUrl,
            backLabel: $backLabel,
            formError: $state->formError,
            sections: self::sectionViewModels($state->sections),
        );
    }

    /**
     * @param EditableSectionInput[] $sections
     * @return FixedPageSectionViewModel[]
     */
    // Builds the render-ready section rows shown by the fixed landing editor. //
    private static function sectionViewModels(array $sections): array
    {
        $items = [];

        foreach ($sections as $index => $section) {
            $items[] = FixedPageSectionViewModel::fromInput($section, $index);
        }

        return $items;
    }
}
