<?php

namespace App\Repositories;

use App\Models\Event;
use App\Models\Image;
use App\Models\Location;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

interface IStoryRepository
{
    // Find Stories landing page.
    public function findLandingPage(): ?Page;

    // Find sections for one landing page id.
    /** @return PageSection[] */
    public function findLandingSections(int $pageId): array;

    // Find Story events used by landing cards.
    /** @return Event[] */
    public function findLandingEvents(): array;

    // Find one Story event by slug.
    public function findEventBySlug(string $slug): ?Event;

    // Find one Story event by id.
    public function findEventById(int $eventId): ?Event;

    // Find one detail page by event id.
    public function findDetailPageByEventId(int $eventId): ?Page;

    // Find sections for one detail page id.
    /** @return PageSection[] */
    public function findDetailSections(int $pageId): array;

    // Find sessions for one Story event.
    /** @return Session[] */
    public function findSessionsByEventId(int $eventId): array;

    // Find locations linked to one Story event sessions.
    /** @return Location[] */
    public function findLocationsByEventId(int $eventId): array;

    // Find ticket prices linked to one Story event sessions.
    /** @return TicketPrice[] */
    public function findTicketPricesByEventId(int $eventId): array;

    // Find gallery images for one Story event.
    /** @return Image[] */
    public function findImagesByEventId(int $eventId): array;
}
