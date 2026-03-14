<?php

namespace App\Services\Page;

use App\Enums\SectionType;
use App\Models\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;
use App\Services\Artist\ArtistService;

class PageService implements IPageService
{
    private IPageRepository $pageRepo;
    private IPageSectionRepository $sectionRepo;

    public function __construct(
        ?IPageRepository $pageRepo = null,
        ?IPageSectionRepository $sectionRepo = null,
    ) {
        $this->pageRepo    = $pageRepo    ?? new PageRepository();
        $this->sectionRepo = $sectionRepo ?? new PageSectionRepository();
    }

    public static function createDefault(): self
    {
        return new self();
    }

    public function getPage(string $slug): Page
    {
        $page = $this->pageRepo->findBySlug($slug);
        if (!$page) {
            throw new \RuntimeException("Page not found: $slug");
        }

        $sections = $this->sectionRepo->findByPageId($page->id);
        foreach ($sections as $section) {
            $section->data = $this->enrichSection(
                SectionType::from($section->sectionType),
                $page->eventId ?? 0
            );
        }
        $page->sections = $sections;
        return $page;
    }

    // ---------------------------------------------------------------------
    // Section router
    // ---------------------------------------------------------------------
    private function enrichSection(SectionType $type, int $eventId): array
    {
        return match ($type) {
            // Static CMS sections
            SectionType::HeroBanner,
            SectionType::AboutSection,
            SectionType::About,
            SectionType::HowItWorks,
            SectionType::Chef,
            SectionType::JazzCard,
            SectionType::YummyCard,
            SectionType::DanceCard,
            SectionType::StoriesCard,
            SectionType::Stories,
            SectionType::HistoryCard,
            SectionType::EventCard,
            SectionType::Explore,
            SectionType::History,
            SectionType::ExploreTileA,
            SectionType::ExploreTileB,
            SectionType::ExploreTileC,
            SectionType::ExploreTileD,
            SectionType::Stats => [],

            // Shared for event detail
            SectionType::Hero,
            SectionType::EventHero       => $this->buildHero($eventId),
            SectionType::AboutUs         => $this->buildAbout($eventId),
            SectionType::Gallery         => $this->buildGallery($eventId),
            SectionType::SessionsTiming  => $this->buildSessions($eventId),
            SectionType::Pricing         => $this->buildPricing($eventId),

            // Yummy
            SectionType::RestaurantCards => $this->buildRestaurantCards(),

            // Jazz
            SectionType::ArtistOverview  => $this->buildArtistOverview(),
            SectionType::AlbumsHighlights=> $this->buildAlbumHighlights($eventId),
            SectionType::EventMeta       => $this->buildEventMeta($eventId),
            SectionType::EventDescription=> $this->buildEventDescription($eventId),

            // Stories / Dance / History
            SectionType::StoryCards      => $this->buildEventTypeCards('Stories'),
            SectionType::DanceCard       => $this->buildEventTypeCards('Dance'),
            SectionType::HistoryCards    => $this->buildEventTypeCards('History'),

            default => [],
        };
    }

    // ---------------------------------------------------------------------
    // Shared build helpers
    // ---------------------------------------------------------------------
    private function buildHero(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
        ];
    }

    private function buildAbout(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
        ];
    }

    private function buildGallery(int $eventId): array
    {
        return [
            'images' => (new ImageService())->findByEventAndTypes($eventId, [
                'gallery_1','gallery_2','gallery_3',
                'restaurant_entrance','interior_seating_area','decoration','dish','detail_hero',
            ]),
        ];
    }

    private function buildSessions(int $eventId): array
    {
        return [
            'sessions' => (new SessionService())->findByEventIdWithLocation($eventId),
            'image'    => (new ImageService())->findOneByEventAndType($eventId, 'sessions_timing_image'),
        ];
    }

    private function buildPricing(int $eventId): array
    {
        return [
            'prices' => (new TicketService())->findPricingByEventId($eventId),
            'images' => (new ImageService())->findByEventAndTypes($eventId, [
                'pricing_section_img_1','pricing_section_img_2','pricing_section_img_3',
            ]),
        ];
    }

    // ---------------------------------------------------------------------
    // Yummy
    // ---------------------------------------------------------------------
    private function buildRestaurantCards(): array
    {
        $eventService   = new EventService();
        $sessionService = new SessionService();
        $imageService   = new ImageService();
        $ticketService  = new TicketService();

        $cards    = $eventService->findYummyCards();
        $eventIds = array_column($cards, 'id');
        $images        = $imageService->findByEventIdsAndTypes($eventIds, ['card_image', 'hero_section_bg']);
        $sessions      = $sessionService->findGroupedByEventIds($eventIds, limit: 3);
        $regularRanges = $ticketService->findRegularPriceRangeByEventIds($eventIds);

        return [
            'restaurants' => array_map(fn($card) => [
                ...$card,
                'card_image'    => $this->firstImageOfType($images[$card['id']] ?? [], 'card_image'),
                'hero_image'    => $this->firstImageOfType($images[$card['id']] ?? [], 'hero_section_bg'),
                'sessions'      => $sessions[$card['id']]      ?? [],
                'regular_range' => $regularRanges[$card['id']] ?? ['min' => null, 'max' => null],
            ], $cards),
            'filters' => [
                'cuisines' => $eventService->findYummyCuisines(),
            ],
        ];
    }

    // ---------------------------------------------------------------------
    // Jazz
    // ---------------------------------------------------------------------
    private function buildArtistOverview(): array
    {
        $eventService   = new EventService();
        $sessionService = new SessionService();
        $imageService   = new ImageService();
        $artistService  = new ArtistService();

        $events   = $eventService->findByType('Jazz');
        $eventIds = array_map(fn($e) => $e->id, $events);

        $sessions = $sessionService->findGroupedByEventIds($eventIds);
        $images   = $imageService->findByEventIdsAndTypes($eventIds, ['card_image']);
        $artists  = $artistService->findByEventIds($eventIds);

        return [
            'events' => array_map(fn($event) => [
                'id'         => $event->id,
                'title'      => $event->title,
                'slug'       => $event->slug,
                'card_image' => ($images[$event->id] ?? [])[0] ?? null,
                'sessions'   => $sessions[$event->id] ?? [],
                'artists'    => $artists[$event->id]  ?? [],
            ], $events),
        ];
    }

    private function buildAlbumHighlights(int $eventId): array
    {
        return [
            'albums' => (new ArtistService())->findAlbumsByEventId($eventId),
        ];
    }

    private function buildEventMeta(int $eventId): array
    {
        $sessions = (new SessionService())->findByEventIdWithLocationAndHall($eventId);
        $prices   = (new TicketService())->findMinPriceByEventIds([$eventId]);

        return [
            'sessions'  => $sessions,
            'min_price' => $prices[$eventId] ?? null,
        ];
    }

    private function buildEventDescription(int $eventId): array
    {
        return [
            'event'   => (new EventService())->findById($eventId),
            'artists' => (new ArtistService())->findByEventId($eventId),
        ];
    }

    // ---------------------------------------------------------------------
    // Stories / Dance / History
    // ---------------------------------------------------------------------
    private function buildEventTypeCards(string $eventType): array
    {
        $eventService   = new EventService();
        $sessionService = new SessionService();
        $imageService   = new ImageService();
        $ticketService  = new TicketService();

        $events   = $eventService->findByType($eventType);
        $eventIds = array_map(fn($e) => $e->id, $events);

        $sessions = $sessionService->findGroupedByEventIds($eventIds);
        $images   = $imageService->findByEventIdsAndTypes($eventIds, ['card_image']);
        $prices   = $ticketService->findMinPriceByEventIds($eventIds);

        return [
            'events' => array_map(fn($event) => [
                'id'         => $event->id,
                'title'      => $event->title,
                'slug'       => $event->slug,
                'card_image' => ($images[$event->id] ?? [])[0] ?? null,
                'sessions'   => $sessions[$event->id] ?? [],
                'min_price'  => $prices[$event->id] ?? null,
            ], $events),
        ];
    }

    private function firstImageOfType(array $images, string $type): ?object
    {
        foreach ($images as $image) {
            if (($image->imageType ?? null) === $type) {
                return $image;
            }
        }
        return null;
    }
}
