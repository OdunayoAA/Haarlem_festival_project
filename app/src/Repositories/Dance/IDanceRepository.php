<?php

namespace App\Repositories\Dance;

use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\Image;
use App\Models\Artist;

interface IDanceRepository
{
    public function findLandingPage(): ?Page;

    /** @return PageSection[] */
    public function findLandingSections(int $pageId): array;

    /** @return Event[] */
    public function findDanceEvents(): array;

    public function findEventBySlug(string $slug): ?Event;

    public function findEventById(int $eventId): ?Event;

    public function findDetailPageByEventId(int $eventId): ?Page;

    /** @return PageSection[] */
    public function findDetailSections(int $pageId): array;

    /** @return Session[] */
    public function findSessionsByEventId(int $eventId): array;

    /** @return TicketPrice[] */
    public function findTicketPricesByEventId(int $eventId): array;

    /** @return Image[] */
    public function findImagesByEventId(int $eventId): array;

    /** @return Artist[] */
    public function findArtistsByEventId(int $eventId): array;
}