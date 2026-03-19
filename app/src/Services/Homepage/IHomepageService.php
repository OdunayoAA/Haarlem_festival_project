<?php

namespace App\Services\Homepage;

use App\Models\Page;
use App\Models\PageSection;

interface IHomepageService
{
    public function getPage(): ?Page;

    /**
     * @return PageSection[]
     */
    public function getSections(): array;
}