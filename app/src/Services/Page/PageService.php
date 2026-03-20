<?php

namespace App\Services\Page;

use App\Enum\SectionType;
use App\Models\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Services\Artist\ArtistService;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Ticket\TicketRepository;

class PageService implements IPageService
{
    private IPageRepository $pageRepo;
    private IPageSectionRepository $sectionRepo;

    public function __construct(
        ?IPageRepository $pageRepo = null,
        ?IPageSectionRepository $sectionRepo = null,
    ) {
        $this->pageRepo = $pageRepo ?? new PageRepository();
        $this->sectionRepo = $sectionRepo ?? new PageSectionRepository();
    }

    public static function createDefault(): self
    {
        return new self();
    }

    public function getPage(string $slug): Page
    {
        $page = $this->pageRepo->findBySlug($slug);

        if ($page === null) {
            throw new \RuntimeException("Page not found: {$slug}");
        }

        $sections = $this->sectionRepo->findByPageId($page->id ?? 0);

        foreach ($sections as $section) {
            $enrichedData = $this->enrichSection(
                SectionType::from($section->sectionType),
                $page->eventId ?? 0,
                $page->eventType ?? null
            );
            
            // Store enriched data array for backward compatibility
            $section->data = $enrichedData;
            
            // Safely assign enriched data to typed properties
            // This replaces the unsafe dynamic property assignment and maintains type safety
            $section->enrichWithData($enrichedData);
        }

        $page->sections = $sections;

        return $page;
    }

    //welcome
    /**
     * Enriches a page section with typed data based on the section type.
     * Returns an array with keys that map to PageSection properties.
     *
     * @param SectionType $type The section type to enrich
     * @param int $eventId The event ID for context
     * @param ?string $eventType Optional event type (Jazz, Yummy, Dance, Stories, History)
     * @return array<string, mixed> Enriched data with keys matching PageSection properties
     */
    private function enrichSection(SectionType $type, int $eventId, ?string $eventType = null): array
    {
        return match ($type) {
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

            SectionType::Hero,
            SectionType::EventHero => $this->buildHero($eventId, $eventType),
            SectionType::AboutUs => $this->buildAbout($eventId),
            SectionType::Gallery => $this->buildGallery($eventId),
            SectionType::SessionsTiming => $this->buildSessions($eventId),
            SectionType::Pricing => $this->buildPricing($eventId),

            SectionType::RestaurantCards => $this->buildRestaurantCards(),

            SectionType::ArtistOverview => $this->buildArtistOverview($eventType),
            SectionType::ArtistsSection => $this->buildDanceArtists(),
            SectionType::AlbumsHighlights => $this->buildAlbumHighlights($eventId),
            SectionType::EventMeta => $this->buildEventMeta($eventId),
            SectionType::EventDescription => $this->buildEventDescription($eventId),

            SectionType::ProgramSection => $this->buildDanceProgram(),
            SectionType::StoryCards => $this->buildEventTypeCards('Stories'),
            SectionType::DanceCard => $this->buildEventTypeCards('Dance'),
            SectionType::HistoryCards => $this->buildEventTypeCards('History'),
            SectionType::FestivalPasses => $this->buildFestivalPasses($eventType),

            SectionType::ArtistHero,
            SectionType::ArtistTracks,
            SectionType::ArtistCareer,
            SectionType::ArtistSchedule,
            SectionType::ArtistGallery,
            SectionType::ArtistPlatforms => [],

            default => [],
        };
    }

    private function buildHero(int $eventId, ?string $eventType = null): array
    {
        $eventService = new EventService();
        $imageService = new ImageService();
        
        $event = $eventService->findById($eventId);
        $detailHeroImage = $imageService->findOneByEventAndType($eventId, 'detail_hero');
        
        $data = [
            'event' => $event,
            'detail_hero' => $detailHeroImage?->fileName ?? 'placeholder-detail.jpg',
            'videoUrl' => $event?->promo_video_url ?? '',
        ];

        if ($eventType !== null && strcasecmp($eventType, 'yummy') === 0) {
            $data['hero'] = $eventService->getHero($eventId);
        }

        return $data;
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
                'gallery_1',
                'gallery_2',
                'gallery_3',
                'restaurant_entrance',
                'interior_seating_area',
                'decoration',
                'dish',
            ]),
        ];
    }

    private function buildSessions(int $eventId): array
    {
        return [
            'sessions' => [], // session details feature removed
            'image' => (new ImageService())->findOneByEventAndType($eventId, 'sessions_timing_image'),
        ];
    }

    private function buildPricing(int $eventId): array
    {
        return [
            'prices' => (new TicketService())->findPricingByEventId($eventId),
            'images' => (new ImageService())->findByEventAndTypes($eventId, [
                'pricing_section_img_1',
                'pricing_section_img_2',
                'pricing_section_img_3',
            ]),
        ];
    }

    private function buildRestaurantCards(): array
    {
        $eventService = new EventService();
        $sessionService = new SessionService();
        $imageService = new ImageService();
        $ticketService = new TicketService();

        $events = $eventService->findByType('Yummy');
        $eventIds = array_map(
            fn($event) => $event->id,
            array_filter($events, fn($event) => $event->id !== null)
        );

        $images = $imageService->findByEventIdsAndTypes($eventIds, ['card_image', 'hero_section_bg']);
        $sessions = $sessionService->findGroupedByEventIds($eventIds, 3);
        $regularRanges = $ticketService->findRegularPriceRangeByEventIds($eventIds);

        return [
            'restaurants' => array_map(
                function ($event) use ($images, $sessions, $regularRanges) {
                    $eventId = $event->id;

                    return [
                        'id' => $eventId,
                        'title' => $event->title,
                        'slug' => $event->slug,
                        'description' => $event->description,
                        'hero_image' => $this->firstImageOfType($images[$eventId] ?? [], 'hero_section_bg'),
                        'card_image' => $this->firstImageOfType($images[$eventId] ?? [], 'card_image'),
                        'sessions' => $sessions[$eventId] ?? [],
                        'regular_range' => $regularRanges[$eventId] ?? ['min' => null, 'max' => null],
                    ];
                },
                $events
            ),
            'filters' => [
                'cuisines' => [],
            ],
        ];
    }

    private function buildArtistOverview(?string $eventType = null): array
    {
        $eventService = new EventService();
        $sessionService = new SessionService();
        $imageService = new ImageService();
        $artistService = new ArtistService();
        $ticketService = new TicketService();

        // Use eventType to filter Jazz events
        $events = $eventService->findByType($eventType ?? 'Jazz');
        $eventIds = array_map(fn($event) => $event->id, $events);

        if (empty($eventIds)) {
            return ['events' => []];
        }

        $sessions = $sessionService->findGroupedByEventIds($eventIds);
        $images = $imageService->findByEventIdsAndTypes($eventIds, ['card_image']);
        $artists = $artistService->findByEventIdsGrouped($eventIds);
        $prices = $ticketService->findMinPriceByEventIds($eventIds);

        return [
            'events' => array_map(
                fn($event) => (object)[
                    'id' => $event->id,
                    'title' => $event->title,
                    'slug' => $event->slug,
                    'description' => $event->description,
                    'cardImage' => (($images[$event->id] ?? [])[0]) ? (object)['fileName' => (($images[$event->id] ?? [])[0])?->fileName] : null,
                    'sessions' => array_map(fn($s) => (object)[
                        'sessionDate' => $s->sessionDate,
                        'startTime' => $s->startTime,
                        'endTime' => $s->endTime,
                    ], $sessions[$event->id] ?? []),
                    'artists' => $artists[$event->id] ?? [],
                    'minPrice' => $prices[$event->id] ?? null,
                ],
                $events
            ),
        ];
    }

    private function buildDanceArtists(): array
    {
        return [
            'artists' => (new ArtistService())->findByType('DJ'),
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
        $sessionRepo = new SessionRepository();
        $locationRepo = new LocationRepository();
        $hallRepo = new HallRepository();
        $ticketService = new TicketService();
        
        $sessions = $sessionRepo->findByEventId($eventId);
        $prices = $ticketService->findMinPriceByEventIds([$eventId]);

        // Collects all hall IDs to load them
        $hallIds = array_filter(
            array_map(fn($s) => $s->hallId, $sessions),
            fn($id) => $id !== null
        );
        $halls = !empty($hallIds) ? $hallRepo->findByIds($hallIds) : [];

        // Enriches sessions with location and hall data
        $enrichedSessions = array_map(function ($session) use ($locationRepo, $halls, $prices) {
            $location = $locationRepo->findById($session->locationId);
            $hall = $session->hallId !== null ? ($halls[$session->hallId] ?? null) : null;
            
            // Creates a dynamic object with all needed properties for the view
            $data = (object)[
                'id' => $session->id,
                'eventId' => $session->eventId,
                'sessionDate' => $session->sessionDate,
                'startTime' => $session->startTime,
                'endTime' => $session->endTime,
                'language' => $session->language,
                'minPrice' => $prices[$session->eventId] ?? null,
                'location' => $location ? (object)['name' => $location->name] : null,
                'hall' => $hall ? (object)['name' => $hall->name] : null,
            ];
            
            return $data;
        }, $sessions);

        return [
            'sessions' => $enrichedSessions,
            'min_price' => $prices[$eventId] ?? null,
        ];
    }

    private function buildEventDescription(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
            'artists' => (new ArtistService())->findByEventId($eventId),
        ];
    }

    private function buildEventTypeCards(string $eventType): array
    {
        $eventService = new EventService();
        $sessionService = new SessionService();
        $imageService = new ImageService();
        $ticketService = new TicketService();

        $events = $eventService->findByType($eventType);
        $eventIds = array_map(fn($event) => $event->id, $events);

        $sessions = $sessionService->findGroupedByEventIds($eventIds);
        $images = $imageService->findByEventIdsAndTypes($eventIds, ['card_image']);
        $prices = $ticketService->findMinPriceByEventIds($eventIds);

        return [
            'events' => array_map(
                fn($event) => [
                    'id' => $event->id,
                    'title' => $event->title,
                    'slug' => $event->slug,
                    'card_image' => ($images[$event->id] ?? [])[0] ?? null,
                    'sessions' => $sessions[$event->id] ?? [],
                    'min_price' => $prices[$event->id] ?? null,
                ],
                $events
            ),
        ];
    }

    private function buildDanceProgram(): array
    {
        $eventService = new EventService();
        $sessionService = new SessionService();
        $artistService = new ArtistService();
        $locationRepo = new LocationRepository();

        $events = $eventService->findByType('Dance');
        $eventIds = array_map(
            fn($event) => $event->id,
            array_filter($events, fn($event) => $event->id !== null)
        );

        $sessions = $sessionService->findGroupedByEventIds($eventIds, 50);
        $artists = $artistService->findByEventIdsGrouped($eventIds);

        $locationIds = [];
        foreach ($events as $event) {
            if ($event->id === null) {
                continue;
            }

            $firstSession = ($sessions[$event->id] ?? [])[0] ?? null;
            if ($firstSession?->locationId) {
                $locationIds[] = $firstSession->locationId;
            }
        }

        $locations = $locationRepo->findByIds(array_values(array_unique($locationIds)));

        $cards = [];

        foreach ($events as $event) {
            if ($event->id === null) {
                continue;
            }

            $eventSessions = $sessions[$event->id] ?? [];
            $firstSession = $eventSessions[0] ?? null;

            if (!$firstSession) {
                continue;
            }

            $eventArtists = $artists[$event->id] ?? [];

            $locationName = 'Venue';
            if (isset($locations[$firstSession->locationId])) {
                $locationName = $locations[$firstSession->locationId]->name;
            }

            $cards[] = [
                'title' => $event->title,
                'slug' => $event->slug,
                'hero_image' => $event->hero_image ?? '/assets/dance/events/default.jpg',
                'session_date' => $firstSession->sessionDate,
                'start_time' => $firstSession->startTime,
                'end_time' => $firstSession->endTime,
                'location_name' => $locationName,
                'day' => strtolower(date('l', strtotime($firstSession->sessionDate))),
                'artists' => array_map(
                    fn($artist) => [
                        'name' => $artist->name ?? '',
                        'slug' => $artist->slug ?? '',
                        'image_url' => $artist->imageUrl ?? '',
                    ],
                    $eventArtists
                ),
                'is_multi_artist' => count($eventArtists) > 1,
                'artists_popup_json' => json_encode(
                    array_map(
                        fn($artist) => [
                            'name' => $artist->name ?? '',
                            'slug' => $artist->slug ?? '',
                            'image_url' => $artist->imageUrl ?? '',
                        ],
                        $eventArtists
                    )
                ),
            ];
        }

        return [
            'cards' => $cards,
          ];
    }
  
    private function buildFestivalPasses(?string $eventType = null): array
    {
        $eventTypeMap = [
            'Jazz' => 1,
            'Yummy' => 2,
            'Dance' => 3,
            'Stories' => 4,
            'History' => 5,
        ];
        
        $eventTypeId = $eventTypeMap[$eventType] ?? null;
        
        if ($eventTypeId === null) {
            return ['passes' => []];
        }

        $festivalPassRepo = new FestivalPassRepository();
        $passes = $festivalPassRepo->findVisibleByEventTypeId($eventTypeId);

        // (IMPORTANT: FestivalPass model properties should be in camelCase to match view expectations :) )
        return [
            'passes' => $passes,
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