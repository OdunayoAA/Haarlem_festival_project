<?php

namespace App\Mappers\CmsMapper;

use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Models\FestivalPass;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\TicketType;

final class CmsEventSessionFormMapper
{
    // Maps one stored ticket price into the typed CMS ticket-price row.
    public function mapTicketPrice(TicketPrice $ticketPrice, string $ticketTypeName): CmsEventTicketPriceFormInput
    {
        return CmsEventTicketPriceFormInput::fromTicketPrice($ticketPrice, $ticketTypeName);
    }

    /**
     * @param array<int, CmsEventTicketPriceFormInput> $ticketPricesByTypeId
     * @param TicketType[] $ticketTypes
     * @param int[] $artistIds
     */
    // Maps one stored session aggregate into the typed CMS session row.
    public function mapSession(Session $session, array $ticketPricesByTypeId, array $ticketTypes, array $artistIds): CmsEventSessionFormInput
    {
        return CmsEventSessionFormInput::fromSession($session, $ticketPricesByTypeId, $ticketTypes, $artistIds);
    }

    // Maps one stored shared festival pass into the typed CMS pass row.
    public function mapFestivalPass(FestivalPass $festivalPass): CmsEventPassFormInput
    {
        return CmsEventPassFormInput::fromFestivalPass($festivalPass);
    }
}
