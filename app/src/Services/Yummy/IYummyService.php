<?php

namespace App\Services\Yummy;

interface IYummyService
{
    /**
     * Return data needed to render a section for a given event.
     */
    public function getSectionData(string $sectionType, int $eventId): array;

    /**
     * Data for landing page cards.
     * Each item: id, title, slug, description, hero_image
     */
    public function getRestaurants(): array;
}
