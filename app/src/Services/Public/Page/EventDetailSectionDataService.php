<?php

namespace App\Services\Public\Page;

use App\Enum\SectionType;
use App\Exceptions\NotFoundException;
use App\Mappers\Page\PageEventDetailSectionMapper;
use App\Models\Database\Event\Event;
use App\Models\Public\Page\EventEntitySectionData;
use App\Services\Public\Event\IEventService;
use App\Services\Image\IImageService;
use App\Services\Session\ISessionService;
use App\Services\Commerce\Ticket\ITicketService;

final class EventDetailSectionDataService implements IEventDetailSectionDataService
{
    public function __construct(
        private IEventService $eventService,
        private IImageService $imageService,
        private ISessionService $sessionService,
        private ITicketService $ticketService,
        private PageEventDetailSectionMapper $eventDetailSectionMapper,
    ) {}

    // Loads one public event detail section. //
    public function build(SectionType $type, int $eventId): ?object
    {
        $event = $this->requireEvent($eventId);

        return match ($type) {
            SectionType::Hero,
            SectionType::EventHero => $this->eventDetailSectionMapper->buildHero($event, $this->heroImages($eventId), $this->eventService->getHero($eventId)),
            SectionType::AboutUs => new EventEntitySectionData($event),
            SectionType::Gallery => $this->eventDetailSectionMapper->buildGallery($this->galleryImages($eventId)),
            SectionType::SessionsTiming => $this->eventDetailSectionMapper->buildSessions($this->sessionService->findByEventIdWithLocation($eventId), $this->imageService->findOneByEventAndType($eventId, 'sessions_timing_image')),
            SectionType::Pricing => $this->eventDetailSectionMapper->buildPricing($this->ticketService->findPricingByEventId($eventId), $this->pricingImages($eventId)),
            SectionType::Reservation => $this->eventDetailSectionMapper->buildReservation($event, $this->sessionService->findByEventIdWithLocation($eventId)),
            default => null,
        };
    }

    // Loads the event required for one detail page. //
    private function requireEvent(int $eventId): Event
    {
        $event = $this->eventService->findById($eventId);

        if ($event !== null) {
            return $event;
        }

        throw new NotFoundException("Event not found: {$eventId}");
    }

    // Loads the images used by the event hero section. //
    private function heroImages(int $eventId): array
    {
        return [
            'card' => $this->imageService->findOneByEventAndType($eventId, 'card_image'),
            'hero' => $this->imageService->findOneByEventAndType($eventId, 'hero_section_bg'),
            'detail' => $this->imageService->findOneByEventAndType($eventId, 'detail_hero'),
        ];
    }

    // Loads the images used by the event gallery. //
    private function galleryImages(int $eventId): array
    {
        return $this->imageService->findByEventAndTypes($eventId, [
            'gallery_1',
            'gallery_2',
            'gallery_3',
            'restaurant_entrance',
            'interior_seating_area',
            'decoration',
            'dish',
        ]);
    }

    // Loads the images used by the event pricing section. //
    private function pricingImages(int $eventId): array
    {
        return $this->imageService->findByEventAndTypes($eventId, [
            'pricing_section_img_1',
            'pricing_section_img_2',
            'pricing_section_img_3',
        ]);
    }
}
