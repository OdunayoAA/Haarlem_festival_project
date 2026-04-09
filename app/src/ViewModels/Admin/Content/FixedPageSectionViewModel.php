<?php

namespace App\ViewModels\Admin\Content;

use App\Models\Admin\Content\EditableSectionInput;

final class FixedPageSectionViewModel
{
    public function __construct(
        public readonly string $fieldPrefix,
        public readonly int $id,
        public readonly string $sectionType,
        public readonly string $sortOrder,
        public readonly string $title,
        public readonly string $content,
        public readonly string $imageUrl,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $subtitle,
        public readonly string $labelText,
        public readonly bool $isJsonContent,
    ) {}

    // Builds one render-ready section editor row from the typed section input. //
    public static function fromInput(EditableSectionInput $input, int $index): self
    {
        $trimmedContent = trim($input->content);

        return new self(
            fieldPrefix: 'sections[' . $index . ']',
            id: $input->id,
            sectionType: $input->sectionType,
            sortOrder: (string) $input->sortOrder,
            title: $input->title,
            content: $input->content,
            imageUrl: $input->imageUrl,
            buttonText: $input->buttonText,
            buttonUrl: $input->buttonUrl,
            subtitle: $input->subtitle,
            labelText: $input->labelText,
            isJsonContent: str_starts_with($trimmedContent, '{') || str_starts_with($trimmedContent, '['),
        );
    }
}
