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
}
