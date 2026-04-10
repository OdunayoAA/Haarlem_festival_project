<?php

namespace App\Services\Factory;

//use App\Services\Yummy\YummyService; //
//use App\Services\Jazz\JazzService; //
// use App\Services\Public\Dance\DanceService; //
use App\Services\History\HistoryService;
// use App\Services\Stories\StoriesService; //

class EventServiceFactory
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function make(string $eventType): mixed
    {
        return match($eventType) {
            //'Yummy'   => YummyService::createDefault(), //
            //'Jazz'    => JazzService::createDefault(), //
            // 'Dance'   => DanceService::createDefault(), //
            'History' => HistoryService::createDefault(),
            // 'Stories' => StoriesService::createDefault(), //
            default   => throw new \InvalidArgumentException("Unknown event type: $eventType")
        };
    }
}
