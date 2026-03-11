<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSection;

interface IHomepageService
{
    // Load homepage page metadata.
    public function getPage(): Page;

    /** @return PageSection[] */
    // Load homepage section rows.
    public function getSections(): array;
}
