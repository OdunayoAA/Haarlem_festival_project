<?php

namespace App\Services\Yummy;

use App\Enums\EventType;
use App\Enums\SectionType;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Image\ImageRepository;
use App\Repositories\Image\IImageRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;
use App\Services\Contracts\IEventService;

class YummyService implements IEventService
{
    public static function createDefault(): self
    {
        return new self(
            EventRepository::createDefault(),
            SessionRepository::createDefault(),
            LocationRepository::createDefault(),
            ImageRepository::createDefault(),
            TicketRepository::createDefault(),
        );
    }

    public function __construct(
        private IEventRepository    $eventRepo,
        private ISessionRepository  $sessionRepo,
        private ILocationRepository $locationRepo,
        private IImageRepository    $imageRepo,
        private ITicketRepository   $ticketRepo,
    ) {}

    public function getSectionData(SectionType $sectionType, int $eventId): array
    {
        return match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::AboutSection,
            SectionType::HowItWorks      => [],

            SectionType::Hero            => $this->buildHero($eventId),

            SectionType::AboutUs         => [
                'event' => $this->eventRepo->findById($eventId),
            ],

            SectionType::SessionsTiming  => [
                'sessions' => $this->buildSessionsWithLocations($eventId),
                'image'    => $this->imageRepo->findByEventAndTypes($eventId, ['sessions_timing_image'])[0] ?? null,
            ],

            SectionType::Pricing         => [
                'prices' => $this->ticketRepo->findPricingByEventId($eventId),
                'images' => $this->imageRepo->findByEventAndTypes($eventId, [
                    'pricing_section_img_1',
                    'pricing_section_img_2',
                    'pricing_section_img_3',
                ]),
            ],

            SectionType::RestaurantCards => $this->buildRestaurantCards(),

            SectionType::Gallery         => [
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

    private function buildHero(int $eventId): array
    {
        $sessions  = $this->sessionRepo->findByEventId($eventId);
        $locIds    = array_unique(array_map(fn($s) => $s->locationId, $sessions));
        $locations = $this->locationRepo->findByIds($locIds);
        $prices    = $this->ticketRepo->findMinPriceByEventIds([$eventId]);
        $cuisinesMap = $this->eventRepo->findCuisinesByEventIds([$eventId]);

        $event = $this->eventRepo->findById($eventId);
        $primaryLocation = $locations[$locIds[0] ?? -1] ?? null;
        $heroImage = $this->imageRepo->findByEventAndTypes($eventId, ['hero_section_bg'])[0] ?? null;

        $heroPayload = (object) [
            'title'        => $event->title ?? '',
            'heroImage'    => $heroImage?->fileName ?? ($event->hero_image ?? ''),
            'address'      => $primaryLocation->address ?? '',
            'city'         => $primaryLocation->city ?? '',
            'sessionCount' => count($sessions),
            'cuisines'     => implode(', ', $cuisinesMap[$eventId] ?? []),
        ];

        return [
            'event'       => $event,
            'hero'        => $heroPayload,
            'images'      => $this->imageRepo->findByEventAndTypes($eventId, ['hero_section_bg']),
            'sessions'    => array_map(fn($s) => [
                'start_time'      => $s->startTime,
                'end_time'        => $s->endTime,
                'available_seats' => $s->availableSeats,
                'total_seats'     => $s->totalSeats,
                'location_name'   => $locations[$s->locationId]->name    ?? '',
                'address'         => $locations[$s->locationId]->address ?? '',
                'city'            => $locations[$s->locationId]->city    ?? '',
                'min_price'       => $prices[$eventId] ?? null,
            ], $sessions),
        ];
    }

    private function buildSessionsWithLocations(int $eventId): array
    {
        $sessions  = $this->sessionRepo->findByEventId($eventId);
        $locIds    = array_unique(array_map(fn($s) => $s->locationId, $sessions));
        $locations = $this->locationRepo->findByIds($locIds);

        return array_map(fn($s) => [
            'start_time'      => $s->startTime,
            'end_time'        => $s->endTime,
            'available_seats' => $s->availableSeats,
            'total_seats'     => $s->totalSeats,
            'location_name'   => $locations[$s->locationId]->name    ?? '',
            'address'         => $locations[$s->locationId]->address ?? '',
            'city'            => $locations[$s->locationId]->city    ?? '',
        ], $sessions);
    }

    private function buildRestaurantCards(): array
    {
        $events    = $this->eventRepo->findByType(EventType::Yummy);
        $eventIds  = array_map(fn($e) => $e->id, $events);
        $images    = $this->imageRepo->findByEventIdsAndType($eventIds, ['card_image', 'hero_section_bg']);
        $sessions  = $this->sessionRepo->findGroupedByEventIds($eventIds, limit: 3);
        $prices     = $this->ticketRepo->findMinPriceByEventIds($eventIds);
        $regularRanges = $this->ticketRepo->findRegularPriceRangeByEventIds($eventIds);
        $cuisineMap = $this->eventRepo->findCuisinesByEventIds($eventIds);

        return [
            'restaurants' => array_map(fn($event) => [
                'id'          => $event->id,
                'title'       => $event->title,
                'slug'        => $event->slug,
                'description' => $event->description,
                'card_image'  => $this->firstImageOfType($images[$event->id] ?? [], 'card_image'),
                'hero_image'  => $this->firstImageOfType($images[$event->id] ?? [], 'hero_section_bg'),
                'sessions'    => $sessions[$event->id]  ?? [],
                'min_price'   => $prices[$event->id] ?? null,
                'regular_range' => $regularRanges[$event->id] ?? ['min'=>null,'max'=>null],
                'cuisines'    => $cuisineMap[$event->id] ?? [],
            ], $events),
            'filters' => [
                'cuisines' => array_values(array_unique(array_merge(...array_values($cuisineMap ?: [[]])))),
                'prices'   => array_values(array_unique(array_filter(array_map(fn($r) => $r['min'] ?? null, $regularRanges))))
            ],
        ];
    }

    private function firstImageOfType(array $images, string $type): ?object
    {
        foreach ($images as $image) {
            if ($image->imageType === $type) {
                return $image;
            }
        }

        return null;
    }
}
