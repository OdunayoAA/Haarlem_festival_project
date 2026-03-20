<?php

namespace App\ViewModels\Admin\PageSections;

final class PageSectionEditViewModel
{
    /**
     * @param array<string, mixed> $inputs
     * @param array<string, string> $errors
     * @param string[] $sectionTypeOptions
     * @param array<int, array<string, mixed>> $structuredFields
     * @param array<int, array<string, mixed>> $structuredImageFields
     */
    public function __construct(
        public readonly int $id,
        public readonly int $pageId,
        public readonly string $sectionType,
        public readonly string $eventType,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $inputs,
        public readonly array $errors,
        public readonly array $sectionTypeOptions,
        public readonly bool $showTitle,
        public readonly bool $showContent,
        public readonly bool $showImageUpload,
        public readonly bool $showButton,
        public readonly bool $showLabelText,
        public readonly bool $showSubtitle,
        public readonly string $currentImagePreviewUrl,
        public readonly array $structuredFields,
        public readonly array $structuredImageFields,
    ) {}
}
