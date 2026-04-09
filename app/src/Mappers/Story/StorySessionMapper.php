<?php

namespace App\Mappers\Story;

use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Models\Admin\Story\StoryEventSessionInput;
use App\Models\Admin\Story\StoryEventTicketPriceInput;

final class StorySessionMapper
{
    /**
     * @param AdminEventSessionInput[] $sessions
     * @return StoryEventSessionInput[]
     */
    public function fromSessionService(array $sessions): array
    {
        return array_map(fn(AdminEventSessionInput $session): StoryEventSessionInput => $this->mapSession($session), $sessions);
    }

    /**
     * @param StoryEventSessionInput[] $sessions
     * @return AdminEventSessionInput[]
     */
    public function toSessionService(array $sessions): array
    {
        return array_map(fn(StoryEventSessionInput $session): AdminEventSessionInput => $this->mapAdminSession($session), $sessions);
    }

    /**
     * @param AdminEventTicketPriceInput[] $prices
     * @return StoryEventTicketPriceInput[]
     */
    private function mapPrices(array $prices): array
    {
        return array_map(fn(AdminEventTicketPriceInput $price): StoryEventTicketPriceInput => new StoryEventTicketPriceInput((int) $price->ticketTypeId, $price->ticketTypeName, $price->price, $price->discount), $prices);
    }

    private function mapSession(AdminEventSessionInput $session): StoryEventSessionInput
    {
        return new StoryEventSessionInput($session->id, $session->locationId, $session->sessionDate, $session->startTime, $session->endTime, $session->language, $session->totalSeats, $session->availableSeats, $session->remarks, $this->mapPrices($session->ticketPrices));
    }

    /**
     * @param StoryEventTicketPriceInput[] $prices
     * @return AdminEventTicketPriceInput[]
     */
    private function mapAdminPrices(array $prices): array
    {
        return array_map(fn(StoryEventTicketPriceInput $price): AdminEventTicketPriceInput => new AdminEventTicketPriceInput($price->ticketTypeId, $price->ticketTypeName, $price->price, $price->discount), $prices);
    }

    private function mapAdminSession(StoryEventSessionInput $session): AdminEventSessionInput
    {
        return new AdminEventSessionInput($session->id, $session->locationId, '', $session->sessionDate, $session->startTime, $session->endTime, $session->language, $session->totalSeats, $session->availableSeats, $session->remarks, $this->mapAdminPrices($session->ticketPrices), []);
    }
}
