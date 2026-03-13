<?php

namespace App\Services\Yummy;

use App\Enums\SectionType;
use App\Models\Yummy\YummyHero;

interface IYummyService
{
    /**
     * Return data needed to render a section for a given event/restaurant.
     * For most sections this is an associative array; for hero it may include a YummyHero-like payload.
     */
    public function getSectionData(SectionType $sectionType, int $eventId): array|YummyHero|null;

    /**
     * Data for the landing page restaurant cards.
     * Returns an array shaped like ['restaurants' => [...]] matching YummyService::buildRestaurantCards().
     */
    public function getRestaurants(): array;
}
