<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsPageFormErrors;
use App\Models\Cms\CmsPageFormInput;
use App\Models\Cms\CmsPageFormOptions;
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

    // Loads the shared metadata needed to build the CMS page form.
    public function getPageFormOptions(): CmsPageFormOptions;

    // Resolves the typed page form input for an existing page.
    public function buildPageFormInputFromPage(Page $page): CmsPageFormInput;

    // Validates one typed CMS page form input against the shared DB rules.
    public function validatePageFormInput(CmsPageFormInput $input, ?int $pageId = null): CmsPageFormErrors;

    // Creates one page from the typed CMS page form input.
    public function createPageFromInput(CmsPageFormInput $input, int $createdBy): int;

    // Updates one page from the typed CMS page form input.
    public function updatePageFromInput(int $pageId, CmsPageFormInput $input): bool;

    // Creates one shared page section row.
    public function createSection(PageSection $section): int;

    // Updates one shared page section row.
    public function updateSection(PageSection $section): bool;

    // Deletes one shared page section row.
    public function deleteSection(int $id): bool;

    // Creates one shared CMS page row directly.
    public function createPage(Page $page): int;

    // Updates one shared CMS page row directly.
    public function updatePage(Page $page): bool;

    // Deletes one shared CMS page row directly.
    public function deletePage(int $id): bool;
}
