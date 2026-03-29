<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Image;
use App\Models\Page\EventEntitySectionData;
use App\Models\Page\EventGallerySectionData;
use App\Models\Page\EventHeroSectionData;
use App\Models\Page\EventPricingSectionData;
use App\Models\Page\EventReservationSectionData;
use App\Models\Page\EventSessionsSectionData;
use App\Models\Yummy\YummyHero;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageEventDetailSectionMapper
{
    public function __construct(
        private ?PageAssetPathMapper $assetPathMapper = null,
        private ?EventService $eventService = null,
        private ?ImageService $imageService = null,
        private ?SessionService $sessionService = null,
        private ?TicketService $ticketService = null,
    ) {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
        $this->eventService = $eventService ?? new EventService();
        $this->imageService = $imageService ?? new ImageService();
        $this->sessionService = $sessionService ?? new SessionService();
        $this->ticketService = $ticketService ?? new TicketService();
    }

    // This maps one event detail section and uses typed page data models for the shared public views.
    public function map(SectionType $type, int $eventId, ?string $eventType): ?object
    {
        return match ($type) {
            SectionType::Hero,
            SectionType::EventHero => $this->buildHero($eventId),
            SectionType::AboutUs => new EventEntitySectionData($this->eventService->findById($eventId)),
            SectionType::Gallery => $this->buildGallery($eventId),
            SectionType::SessionsTiming => $this->buildSessions($eventId),
            SectionType::Pricing => $this->buildPricing($eventId),
            SectionType::Reservation => $this->buildReservation($eventId),
            default => null,
        };
    }

    // This builds the typed event hero data and uses PageAssetPathMapper for the stored hero media path.
    private function buildHero(int $eventId): EventHeroSectionData
    {
        $event = $this->eventService->findById($eventId);
        $cardImage = $this->imageService->findOneByEventAndType($eventId, 'card_image');
        $heroSectionBg = $this->imageService->findOneByEventAndType($eventId, 'hero_section_bg');
        $detailHero = $this->imageService->findOneByEventAndType($eventId, 'detail_hero');
        $heroPath = $detailHero?->fileName ?? $cardImage?->fileName ?? $event->hero_image ?? $heroSectionBg?->fileName ?? '';

        return new EventHeroSectionData(
            event: $event,
            detail_hero: $this->assetPathMapper->normalizeStoredImagePath($heroPath),
            videoUrl: trim((string) ($event->promo_video_url ?? '')),
            hero: $this->buildYummyHero($eventId, $heroPath),
        );
    }

    // This builds the typed event gallery data and uses PageAssetPathMapper for each stored gallery image path.
    private function buildGallery(int $eventId): EventGallerySectionData
    {
        $images = $this->imageService->findByEventAndTypes($eventId, [
            'gallery_1',
            'gallery_2',
            'gallery_3',
            'restaurant_entrance',
            'interior_seating_area',
            'decoration',
            'dish',
        ]);

        return new EventGallerySectionData(array_map(fn(Image $image): Image => $this->normalizedImage($image), $images));
    }

    // This builds the typed sessions section data and uses PageAssetPathMapper for the stored timing image path.
    private function buildSessions(int $eventId): EventSessionsSectionData
    {
        $image = $this->imageService->findOneByEventAndType($eventId, 'sessions_timing_image');

        return new EventSessionsSectionData(
            sessions: $this->sessionService->findByEventIdWithLocation($eventId),
            image: $image !== null ? $this->normalizedImage($image) : null,
        );
    }

    // This builds the typed pricing section data and uses PageAssetPathMapper for the stored pricing images.
    private function buildPricing(int $eventId): EventPricingSectionData
    {
        $images = $this->imageService->findByEventAndTypes($eventId, [
            'pricing_section_img_1',
            'pricing_section_img_2',
            'pricing_section_img_3',
        ]);

        return new EventPricingSectionData(
            prices: $this->ticketService->findPricingByEventId($eventId),
            images: array_map(fn(Image $image): Image => $this->normalizedImage($image), $images),
        );
    }

    // This builds the typed reservation section data for the shared public reservation view.
    private function buildReservation(int $eventId): EventReservationSectionData
    {
        return new EventReservationSectionData(
            event: $this->eventService->findById($eventId),
            sessions: $this->sessionService->findByEventIdWithLocation($eventId),
        );
    }

    // This builds the Yummy hero summary when that event owns one of the shared Yummy hero rows.
    private function buildYummyHero(int $eventId, string $heroPath): ?YummyHero
    {
        $hero = $this->eventService->getHero($eventId);

        return $hero === null ? null : new YummyHero(
            title: $hero->title,
            heroImage: $this->assetPathMapper->normalizeStoredImagePath($hero->heroImage !== '' ? $hero->heroImage : $heroPath),
            address: $hero->address,
            city: $hero->city,
            sessionCount: $hero->sessionCount,
            cuisines: $hero->cuisines,
        );
    }

    // This clones one stored image row while keeping only the normalized public image path needed by the frontend.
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
