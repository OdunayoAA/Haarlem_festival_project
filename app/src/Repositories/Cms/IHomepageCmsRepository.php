<?php

namespace App\Repositories\Cms;

use App\Models\Page;
use App\Models\PageSection;

interface IHomepageCmsRepository
{
    // Save or update one homepage page record.
    public function savePage(Page $page): void;

    /** @param PageSection[] $sections */
    // Save or update all homepage section rows for one page id.
    public function savePageSections(int $pageId, array $sections): void;
}
