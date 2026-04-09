<?php

namespace App\Repositories\EventType;

use App\Models\Database\Event\EventType;

interface IEventTypeRepository
{
    /**
     * @return EventType[]
     */
    public function findAllEventTypes(): array;

    public function findEventTypeById(int $id): ?EventType;
}

