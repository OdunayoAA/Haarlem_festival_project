<?php

namespace App\Repositories\TicketType;

use App\Models\Database\Commerce\TicketType;

interface ITicketTypeRepository
{
    /**
     * @return TicketType[]
     */
    public function findAllTicketTypes(): array;
}

