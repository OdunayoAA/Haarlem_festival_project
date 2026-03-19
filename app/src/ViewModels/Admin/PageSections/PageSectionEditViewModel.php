<?php

namespace App\ViewModels\Admin\PageSections;

final class PageSectionEditViewModel
{
    /**
     * @param array<string, string> $inputs
     * @param array<string, string> $errors
     */
    public function __construct(
        public readonly int $id,
        public readonly int $pageId,
        public readonly string $sectionType,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $inputs,
        public readonly array $errors,
        public readonly bool $showTitle,
        public readonly bool $showContent,
        public readonly bool $showImageUpload,
        public readonly bool $showButton,
        public readonly bool $showLabelText,
        public readonly bool $showSubtitle,
    ) {}
}