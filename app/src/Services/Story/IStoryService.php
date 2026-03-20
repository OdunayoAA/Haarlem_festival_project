<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SessionWithLocation;
use App\Models\Story\StoryDetailPageData;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryLandingPageData;
use App\Models\Story\StoryScheduleDayGroup;
use App\Models\Story\StorySchedulePageData;
use App\Models\TicketPrice;

interface IStoryService
{
    public function getLandingPage(): ?Page;

    public function getLandingPageWithSections(): ?Page;

    /**
     * @return PageSection[]
     */
    public function getSectionsForPage(int $pageId): array;

    /**
     * @return Event[]
     */
    public function getStoryEvents(): array;

    public function getEventBySlug(string $slug): ?Event;

    public function getPageByEventId(int $eventId): ?Page;

    public function getPageBySlug(string $slug): ?Page;

    /**
     * @return SessionWithLocation[]
     */
    public function getSessionsForEvent(int $eventId): array;

    /**
     * @return TicketPrice[]
     */
    public function getPricesForEvent(int $eventId): array;

    /**
     * @return Image[]
     */
    public function getImagesForEvent(int $eventId): array;

    /**
     * @return StoryScheduleDayGroup[]
     */
    public function getScheduleGroups(): array;

    /**
     * @return StoryLandingCardData[]
     */
    public function getLandingCards(): array;

    public function getLandingPageData(): StoryLandingPageData;

    public function getDetailPageDataBySlug(string $slug): StoryDetailPageData;

    public function getSchedulePageData(): StorySchedulePageData;
}
