<?php

namespace App\Repositories\EventType;

use App\Models\EventType;

interface IEventTypeRepository
{
    /**
     * @return EventType[]
     */
    public function findAll(): array;

    public function findById(int $id): ?EventType;
}
