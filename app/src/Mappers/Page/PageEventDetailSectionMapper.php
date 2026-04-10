<?php

namespace App\Mappers\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Content\Image;
use App\Models\Public\Page\EventGallerySectionData;
use App\Models\Public\Page\EventHeroSectionData;
use App\Models\Public\Page\EventPricingSectionData;
use App\Models\Public\Page\EventReservationSectionData;
use App\Models\Public\Page\EventSessionsSectionData;
use App\Models\Public\Yummy\YummyHero;

final class PageEventDetailSectionMapper
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Builds the event hero section. //
    public function buildHero(Event $event, array $heroImages, ?YummyHero $hero): EventHeroSectionData
    {
        $cardImage = $heroImages['card'] ?? null;
        $heroSectionBg = $heroImages['hero'] ?? null;
        $detailHero = $heroImages['detail'] ?? null;
        $heroPath = $detailHero?->fileName ?? $cardImage?->fileName ?? $event->hero_image ?? $heroSectionBg?->fileName ?? '';

        return new EventHeroSectionData(
            event: $event,
            detail_hero: $this->assetPathMapper->normalizeStoredImagePath($heroPath),
            videoUrl: trim((string) ($event->promo_video_url ?? '')),
            hero: $this->normalizedYummyHero($hero, $heroPath),
        );
    }

    // Builds the event gallery section. //
    public function buildGallery(array $images): EventGallerySectionData
    {
        return new EventGallerySectionData(
            array_map(fn(Image $image): Image => $this->normalizedImage($image), $images),
        );
    }

    // Builds the event sessions section. //
    public function buildSessions(array $sessions, ?Image $image): EventSessionsSectionData
    {
        return new EventSessionsSectionData(
            sessions: $sessions,
            image: $image !== null ? $this->normalizedImage($image) : null,
        );
    }

    // Builds the event pricing section. //
    public function buildPricing(array $prices, array $images): EventPricingSectionData
    {
        return new EventPricingSectionData(
            prices: $prices,
            images: array_map(fn(Image $image): Image => $this->normalizedImage($image), $images),
        );
    }

    // Builds the event reservation section. //
    public function buildReservation(Event $event, array $sessions): EventReservationSectionData
    {
        return new EventReservationSectionData(
            event: $event,
            sessions: $sessions,
        );
    }

    // Keeps the Yummy hero image path ready for the frontend. //
    private function normalizedYummyHero(?YummyHero $hero, string $heroPath): ?YummyHero
    {
        if ($hero === null) {
            return null;
        }

        return new YummyHero(
            title: $hero->title,
            heroImage: $this->assetPathMapper->normalizeStoredImagePath($hero->heroImage !== '' ? $hero->heroImage : $heroPath),
            address: $hero->address,
            city: $hero->city,
            sessionCount: $hero->sessionCount,
            cuisines: $hero->cuisines,
        );
    }

    // Keeps the public image path ready for the frontend. //
    private function normalizedImage(Image $image): Image
    {
        return new Image(
            id: $image->id,
            eventId: $image->eventId,
            fileName: $this->assetPathMapper->normalizeStoredImagePath($image->fileName),
            imageType: $image->imageType,
            altText: $image->altText,
            sortOrder: $image->sortOrder,
        );
    }
}
