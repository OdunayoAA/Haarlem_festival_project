<?php

namespace App\Services\Page;

use App\Models\Homepage\HomepagePageData;
use App\Models\Page;

interface IPageService
{
    public function getPage(string $slug): Page;

    public function getHomepageData(): HomepagePageData;
}
