<?php

namespace App\Repositories\PageSection;

use App\Models\Database\Content\PageSection;

interface IPageSectionRepository
{
    /**
     * @return PageSection[]
     */
    public function findPageSectionsByPageId(int $pageId): array;

    public function createPageSection(PageSection $section): int;

    public function updatePageSection(PageSection $section): bool;

    public function deletePageSectionsByPageId(int $pageId): bool;
}