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
    public function savePage(Page $page): void;

    /** @param PageSection[] $sections */
    public function savePageSections(int $pageId, array $sections): void;

    public function saveEvent(Event $event): void;

    /** @param Session[] $sessions */
    public function replaceSessions(int $eventId, array $sessions): void;

    /** @param TicketPrice[] $ticketPrices */
    public function replaceTicketPrices(int $eventId, array $ticketPrices): void;

    /** @param Image[] $images */
    public function replaceImages(int $eventId, array $images): void;
}
