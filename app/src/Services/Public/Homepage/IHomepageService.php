<?php

namespace App\Services\Public\Homepage;

use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;

interface IHomepageService
{
    public function getPage(): ?Page;

    /**
     * @return PageSection[]
     */
    public function getSections(): array;
}