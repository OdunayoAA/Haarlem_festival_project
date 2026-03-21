<?php

namespace App\Repositories\TicketType;

use App\Models\TicketType;

interface ITicketTypeRepository
{
    /**
     * @return TicketType[]
     */
    public function findAll(): array;
}
