<?php

namespace App\Services\Yummy;

interface IYummyService
{
    /**
     * Return data needed to render a section for a given event.
     */
    public function getSectionData(string $sectionType, int $eventId): array|\App\Models\Yummy\YummyHero|null;

    /**
     * Data for landing page cards.
     * Each item: YummyRestaurant model
     */
    public function getRestaurants(): array;
}
