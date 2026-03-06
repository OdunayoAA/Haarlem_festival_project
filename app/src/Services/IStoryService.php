<?php

namespace App\Services;

use App\Dto\Story\StoryDetailData;
use App\Dto\Story\StoryHomepageData;
use App\ViewModels\Admin\StoryAdminDetailViewModel;
use App\ViewModels\Admin\StoryAdminHomepageViewModel;
use App\ViewModels\Story\StoryDetailPageViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;

interface IStoryService
{
    // Build typed Story landing page data for public rendering.
    public function getLandingPage(): StoryLandingPageViewModel;

    // Build typed Story detail page data for public rendering.
    public function getDetailPageBySlug(string $slug): ?StoryDetailPageViewModel;

    // Build typed Story admin homepage editor data.
    public function getAdminHomepage(): StoryAdminHomepageViewModel;

    // Build typed Story admin detail editor data for one event.
    public function getAdminDetail(int $eventId): ?StoryAdminDetailViewModel;

    // Update Stories landing page.
    public function updateHomepage(StoryHomepageData $data): void;

    // Update one Story detail page for one event.
    public function updateDetail(int $eventId, StoryDetailData $data): void;
}