<?php

namespace App\Repositories\Cms;

use App\Models\Page;
use App\Models\PageSection;

interface IHomepageCmsRepository
{
    public function savePage(Page $page): void;

    /** @param PageSection[] $sections */
    public function savePageSections(int $pageId, array $sections): void;
}
