<?php

namespace App\Mappers\Page;

use App\Models\Database\Event\Event;
use App\Models\Public\Page\YummyRestaurantCard;
use App\Models\Public\Page\YummyRestaurantCardsSectionData;
use App\Models\Public\Page\YummyRestaurantFilters;

final class PageYummySectionMapper
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Builds the Yummy restaurant cards. //
    public function buildRestaurantCards(
        array $events,
        array $heroes,
        array $locations,
        array $sessions,
        array $prices,
        array $images,
    ): YummyRestaurantCardsSectionData {
        $restaurants = array_map(
            fn(Event $event): YummyRestaurantCard => $this->mapRestaurant($event, $heroes, $locations, $sessions, $prices, $images),
            $events,
        );

        return new YummyRestaurantCardsSectionData(
            restaurants: $restaurants,
            filters: new YummyRestaurantFilters(
                cuisines: $this->allCuisines($restaurants),
                prices: $this->allPrices($restaurants),
            ),
        );
    }

    // Maps one Yummy event into its restaurant card. //
    private function mapRestaurant(Event $event, array $heroes, array $locations, array $sessions, array $prices, array $images): YummyRestaurantCard
    {
        $hero = $heroes[$event->id] ?? null;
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

    // Collects the cuisine filters shown above the Yummy cards. //
    private function allCuisines(array $restaurants): array
    {
        return array_values(array_unique(array_merge(...array_map(
            fn(YummyRestaurantCard $card) => $card->cuisines,
            $restaurants,
        )) ?: []));
    }

    // Collects the price filters shown above the Yummy cards. //
    private function allPrices(array $restaurants): array
    {
        return array_values(array_filter(array_unique(array_map(
            fn(YummyRestaurantCard $card) => $card->min_price,
            $restaurants,
        ))));
    }
}
