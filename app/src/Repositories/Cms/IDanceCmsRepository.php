<?php

namespace App\Repositories\Cms;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

interface IDanceCmsRepository
{
    public static function createDefault(): self;

    public function savePage(Page $page): void;

    public function savePageSections(int $pageId, array $sections): void;

    public function saveEvent(Event $event): void;

    public function saveSessions(int $eventId, array $sessions): void;

    public function saveTicketPrices(array $ticketPrices): void;

    public function replaceImages(int $eventId, array $images): void;

    public function replaceSessionArtists(int $sessionId, array $artistIds): void;
}