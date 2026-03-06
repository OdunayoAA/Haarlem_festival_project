<?php

namespace App\Repository\Yummy;

interface IYummyRepository
{
    public function getHero(int $eventId): array;
    public function getSessions(int $eventId): array;
    public function getPricing(int $eventId): array;
    public function getPricingImages(int $eventId): array;
    public function getGallery(int $eventId): array;
    /** list of Yummy events for landing page */
    public function getRestaurants(): array;
}
