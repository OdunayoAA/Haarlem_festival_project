<?php
// App/Services/Yummy/YummyService.php
namespace App\Services\Yummy;

use App\Repositories\Image\IImageRepository;
use App\Repositories\Image\ImageRepository;
use App\Repositories\Yummy\IYummyRepository;
use App\Repositories\Yummy\YummyRepository;
use App\Models\Yummy\YummyRestaurant;

class YummyService implements IYummyService
{
    public static function createDefault(): self
    {
        return new self(
            YummyRepository::createDefault(),
            ImageRepository::createDefault(),
        );
    }

    public function __construct(
        private IYummyRepository $repo,
        private IImageRepository $imageRepo,
    ) {}

    public function getSectionData(string $sectionType, int $eventId): array
    {
        return match ($sectionType) {
            'hero'             => ['hero'          => $this->repo->getHero($eventId)],
            'sessions_timing'  => [
                'sessions' => $this->repo->getSessions($eventId),
                'image'    => $this->imageRepo->findByEventAndTypes($eventId, ['sessions_timing_image'])[0] ?? null,
            ],
            'pricing'          => [
                'prices' => $this->repo->getPricing($eventId),
                'images' => $this->imageRepo->findByEventAndTypes($eventId, [
                    'pricing_section_img_1',
                    'pricing_section_img_2',
                    'pricing_section_img_3',
                ]),
            ],
            'restaurant_cards' => [
                'restaurants' => $this->getRestaurants(),
                'filters'     => $this->repo->getFilters(),
            ],
            'gallery'          => [
                'images' => $this->imageRepo->findByEventAndTypes($eventId, [
                    'restaurant_entrance',
                    'interior_seating_area',
                    'decoration',
                    'dish',
                ]),
            ],
            default => [],
        };
    }

    /** @return YummyRestaurant[] */
    public function getRestaurants(): array
    {
        return $this->repo->getRestaurants();
    }
}
