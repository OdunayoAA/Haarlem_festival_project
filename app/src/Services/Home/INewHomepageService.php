<?php

namespace App\Services\Home;

use App\Models\Page;
use App\Models\PageSection;
use App\ViewModels\HomepageViewModel;

interface INewHomepageService
{
    /** @return PageSection[] sorted for rendering */
    public function getSortedSections(int $pageId): array;

    public function getPage(string $slug = 'home'): Page;
}
