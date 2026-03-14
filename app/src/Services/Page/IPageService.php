<?php

namespace App\Services\Page;

use App\Models\Page;

interface IPageService
{
    public function getPage(string $slug): Page;
}
