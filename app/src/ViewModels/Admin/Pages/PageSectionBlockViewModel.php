<?php

namespace App\ViewModels\Admin\Pages;

use App\Enum\SectionType;
use App\Models\Cms\CmsSectionFormState;
use App\ViewModels\Admin\PageSections\PageSectionEditViewModel;

final class PageSectionBlockViewModel
{
    public function __construct(
        public readonly string $heading,
        public readonly string $fieldPrefix,
        public readonly PageSectionEditViewModel $form,
    ) {}

    /**
     * @param CmsSectionFormState[] $blockStates
     * @return self[]
     */
    // Builds the shared content block cards used by both page and event editors.
    public static function fromBlockStates(array $blockStates, string $prefix = 'blocks'): array
    {
        $counts = [];
        $blocks = [];

        foreach ($blockStates as $index => $blockState) {
            $form = PageSectionEditViewModel::fromState($blockState);
            $counts[$form->sectionType] = ($counts[$form->sectionType] ?? 0) + 1;

            $blocks[] = new self(
                heading: self::blockHeading($form->sectionType, $counts[$form->sectionType]),
                fieldPrefix: $prefix . '[' . $index . ']',
                form: $form,
            );
        }

        return $blocks;
    }

    // Builds the content block heading shown for one repeated or unique template section.
    private static function blockHeading(string $sectionType, int $occurrence): string
    {
        $label = SectionType::tryFrom($sectionType)?->label() ?? ucwords(str_replace('_', ' ', $sectionType));

        return $occurrence > 1 ? $label . ' #' . $occurrence : $label;
    }
}
