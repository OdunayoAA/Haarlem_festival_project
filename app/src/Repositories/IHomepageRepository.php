<?php

namespace App\Repositories;

use App\Models\Page;
use App\Models\PageSection;

interface IHomepageRepository
{
    // Load the homepage page record.
    public function findHomepagePage(): ?Page;

    /** @return PageSection[] */
    // Load all section rows for one homepage page id.
    public function findHomepageSections(int $pageId): array;

    // Save or update one homepage page record.
    public function savePage(Page $page): void;

    /** @param PageSection[] $sections */
    // Save or update all homepage section rows for one page id.
    public function savePageSections(int $pageId, array $sections): void;
}
