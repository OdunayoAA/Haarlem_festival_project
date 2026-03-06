<?php

namespace App\Services\Yummy;

use App\Repository\Yummy\IYummyRepository;
use App\Repository\Yummy\YummyRepository;

class YummyService implements IYummyService
{
    public static function createDefault(): self
    {
        return new self(YummyRepository::createDefault());
    }

    public function __construct(private IYummyRepository $repo) {}

    public function getSectionData(string $sectionType, int $eventId): array
    {
        return match($sectionType) {

            'hero' =>
                $this->repo->getHero($eventId),

            'about_us' =>
                [],

            'sessions_timing' => [
                'sessions' => $this->repo->getSessions($eventId),
            ],

            'pricing' => [
                'prices' => $this->repo->getPricing($eventId),
                'images' => $this->repo->getPricingImages($eventId),
            ],

            'chef' =>
                [],

            'gallery' => [
                'images' => $this->repo->getGallery($eventId),
            ],

            default => []
        };
    }

    public function getRestaurants(): array
    {
        return $this->repo->getRestaurants();
    }
}
