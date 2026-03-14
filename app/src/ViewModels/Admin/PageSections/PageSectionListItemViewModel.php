<?php

namespace App\ViewModels\Admin\PageSections;

final class PageSectionListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly int $pageId,
        public readonly string $sectionType,
        public readonly string $title,
        public readonly int $sortOrder,
        public readonly bool $isVisible,
    ) {}
}