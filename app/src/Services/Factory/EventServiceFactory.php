<?php

namespace App\Services\Factory;

use App\Enums\EventType;
use App\Services\Contracts\IEventService;
use App\Services\Dance\DanceService;
use App\Services\History\HistoryService;
use App\Services\Jazz\JazzService;
use App\Services\Stories\StoriesService;
use App\Services\Yummy\YummyService;

class EventServiceFactory
{
    public static function createDefault(): self
    {
        return new self();
    }

    /**
     * @param EventType|string $type
     */
    public function make(EventType|string $type): IEventService
    {
        $enum = $type instanceof EventType ? $type : EventType::from((string)$type);

        return match ($enum) {
            EventType::Jazz     => JazzService::createDefault(),
            EventType::Yummy    => YummyService::createDefault(),
            EventType::Dance    => DanceService::createDefault(),
            EventType::Stories  => StoriesService::createDefault(),
            EventType::History  => HistoryService::createDefault(),
        };
    }
}
