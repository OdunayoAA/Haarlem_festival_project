<?php

namespace App\Services\Cms;

use App\Models\Page;
use App\Models\PageSection;

interface ICmsPageService
{
    /**
     * @return Page[]
     */
    public function getPages(): array;

    public function getPageById(int $id): ?Page;

    /**
     * @return PageSection[]
     */
    public function getSectionsForPage(int $pageId): array;

    public function getSectionById(int $id): ?PageSection;

    public function createSection(PageSection $section): int;

    public function updateSection(PageSection $section): bool;

    public function deleteSection(int $id): bool;

    public function createPage(Page $page): int;

    public function updatePage(Page $page): bool;

    public function deletePage(int $id): bool;
}
