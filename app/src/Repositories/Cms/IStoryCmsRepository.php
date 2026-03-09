<?php

namespace App\Repositories\Cms;

use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

interface IStoryCmsRepository
{
    // Save one page.
    public function savePage(Page $page): void;

    /** @param PageSection[] $sections */
    // Save one or more sections for a page.
    public function savePageSections(int $pageId, array $sections): void;

    // Save one event.
    public function saveEvent(Event $event): void;

    /** @param Session[] $sessions */
    // Replace all sessions for one event.
    public function replaceSessions(int $eventId, array $sessions): void;

    /** @param TicketPrice[] $ticketPrices */
    // Replace all ticket prices for one event.
    public function replaceTicketPrices(int $eventId, array $ticketPrices): void;

    /** @param Image[] $images */
    // Replace all images for one event.
    public function replaceImages(int $eventId, array $images): void;
}
