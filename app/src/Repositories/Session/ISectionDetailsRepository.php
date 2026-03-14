<?php

namespace App\Repositories\Session;

use App\Models\SessionWithLocation;
use App\Models\SessionWithLocationAndHall;

interface ISessionDetailsRepository
{
    /**
     * @return SessionWithLocation[]
     */
    public function findByEventIdWithLocation(int $eventId): array;

    /**
     * @return SessionWithLocationAndHall[]
     */
    public function findByEventIdWithLocationAndHall(int $eventId): array;
}