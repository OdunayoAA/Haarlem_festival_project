<?php

namespace App\Mappers\Page;

use App\Models\Page\YummyRestaurantCard;
use App\Models\Page\YummyRestaurantCardsSectionData;
use App\Models\Page\YummyRestaurantFilters;
use App\Repositories\Location\LocationRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageYummySectionMapper
{
    public function __construct(private ?PageAssetPathMapper $assetPathMapper = null)
    {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This builds the typed Yummy restaurant cards and uses PageAssetPathMapper for the stored restaurant media.
    public function buildRestaurantCards(): YummyRestaurantCardsSectionData
    {
        $events = (new EventService())->findByType('Yummy');
        $eventIds = array_values(array_filter(array_map(fn($event) => $event->id, $events)));
        $images = (new ImageService())->findByEventIdsAndTypes($eventIds, ['card_image', 'hero_section_bg']);
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds, 3);
        $prices = (new TicketService())->findRegularPriceRangeByEventIds($eventIds);
        $locations = $this->findLocationsByEvent($sessions);
        $restaurants = array_map(fn($event): YummyRestaurantCard => $this->mapRestaurant($event, $images, $sessions, $prices, $locations), $events);

        return new YummyRestaurantCardsSectionData(
            restaurants: $restaurants,
            filters: new YummyRestaurantFilters(
                cuisines: $this->allCuisines($restaurants),
                prices: $this->allPrices($restaurants),
            ),
        );
    }

    // This maps one Yummy event into the typed restaurant card used by the shared Yummy landing page.
    private function mapRestaurant($event, array $images, array $sessions, array $prices, array $locations): YummyRestaurantCard
    {
        $hero = (new EventService())->getHero($event->id);
        $location = $locations[$event->id] ?? null;
        $range = $prices[$event->id] ?? ['min' => null, 'max' => null];
        $cardImage = trim((string) ($event->hero_image ?? ''));
        $cardImage = $cardImage !== '' ? $cardImage : (string) ($this->assetPathMapper->firstImageOfType($images[$event->id] ?? [], 'card_image')?->fileName ?? '');
        $heroImage = (string) ($this->assetPathMapper->firstImageOfType($images[$event->id] ?? [], 'hero_section_bg')?->fileName ?? '');

        return new YummyRestaurantCard(
            id: (int) $event->id,
            title: trim((string) $event->title),
            slug: trim((string) $event->slug),
            description: $event->description,
            location: trim(((string) ($hero?->address ?? '')) . ', ' . ((string) ($hero?->city ?? '')), ', '),
            address: trim((string) ($location?->fullAddress() ?? '')),
            cuisines: trim((string) ($hero?->cuisines ?? '')) !== '' ? array_map('trim', explode(',', (string) $hero?->cuisines)) : [],
            hero_image: $this->assetPathMapper->normalizeStoredImagePath($heroImage),
            card_image: $this->assetPathMapper->normalizeStoredImagePath($cardImage),
            sessions: $sessions[$event->id] ?? [],
            min_price: $range['min'] ?? null,
            max_price: $range['max'] ?? null,
            lat: isset($location?->lat) ? (float) $location->lat : null,
            lng: isset($location?->lng) ? (float) $location->lng : null,
        );
    }

    // This resolves the first live venue per Yummy event so the cards and map can share one location source.
    private function findLocationsByEvent(array $sessions): array
    {
        $eventLocations = [];
        $locationIds = [];

        foreach ($sessions as $eventId => $eventSessions) {
            $firstSession = $eventSessions[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $eventLocations[$eventId] = (int) $firstSession->locationId;
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        $locations = (new LocationRepository())->findByIds(array_values(array_unique($locationIds)));

        return array_map(fn(int $locationId) => $locations[$locationId] ?? null, $eventLocations);
    }

    // This collects the unique cuisine filters shown above the typed Yummy restaurant cards.
    private function allCuisines(array $restaurants): array
    {
        return array_values(array_unique(array_merge(...array_map(fn(YummyRestaurantCard $card) => $card->cuisines, $restaurants)) ?: []));
    }

    // This collects the unique price filters shown above the typed Yummy restaurant cards.
    private function allPrices(array $restaurants): array
    {
        return array_values(array_filter(array_unique(array_map(fn(YummyRestaurantCard $card) => $card->min_price, $restaurants))));
    }
}
