<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SessionWithLocation;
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
}
