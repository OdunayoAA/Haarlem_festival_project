<?php

namespace App\ViewModels\Admin\PageSections;

use App\Models\PageSection;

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

    // Maps one shared page section into the admin section list row.
    public static function fromSection(PageSection $section): self
    {
        return new self(
            id: (int) ($section->id ?? 0),
            pageId: $section->page_id,
            sectionType: $section->section_type,
            title: $section->title ?? '',
            sortOrder: (int) ($section->sort_order ?? 0),
            isVisible: (bool) ($section->is_visible ?? true),
        );
    }
}
