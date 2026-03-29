<?php

namespace App\Services\Cms\Page;

use App\Models\Page;
use App\Models\PageSection;

interface ICmsPageService
{
    /**
     * @return Page[]
     */
    // Loads every CMS page with its shared section data for the admin index.
    public function getPages(): array;

    // Loads one CMS page and its sections for the admin edit flow.
    public function getPageById(int $id): ?Page;

    // Loads one homepage or landing page and blocks event detail pages from this CMS flow.
    public function requireStandalonePage(int $id): Page;

    /**
     * @return PageSection[]
     */
    // Loads every section for one CMS page.
    public function getSectionsForPage(int $pageId): array;

    /**
     * @return string[]
     */
    // Loads the section-type choices that belong to one shared CMS page context.
    public function getSectionTypeOptionsForPage(Page $page): array;

    // Loads one CMS page section by id.
    public function getSectionById(int $id): ?PageSection;

    // Creates one shared page section row.
    public function createSection(PageSection $section): int;

    // Updates one shared page section row.
    public function updateSection(PageSection $section): bool;

    // Deletes one shared page section row.
    public function deleteSection(int $id): bool;

    // Deletes one standalone CMS page row directly.
    public function deleteStandalonePage(int $id): bool;
}