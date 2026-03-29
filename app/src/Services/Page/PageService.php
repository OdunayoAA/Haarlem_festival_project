<?php

namespace App\Services\Page;

use App\Enum\SectionType;
use App\Exceptions\PageNotFoundException;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageService implements IPageService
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

    public function getPage(string $slug): Page
    {
        $page = $this->pageRepo->findBySlug($slug);

        if ($page === null) {
            throw new PageNotFoundException("Page not found: {$slug}");
        }

        $sections = $this->sectionRepo->findByPageId($page->id ?? 0);
        $pageContext = $this->buildPageContext($page);

        foreach ($sections as $section) {
            $sectionType = SectionType::tryFrom($section->sectionType);

            if ($sectionType === null) {
                continue;
            }

            $enrichedData = $this->enrichSection(
                $sectionType,
                $page->eventId ?? 0,
                $page->eventType ?? null,
                (string) ($page->slug ?? ''),
                $pageContext,
            );

            $section->data = $enrichedData;
            $section->enrichWithData($enrichedData);

            if ($this->isJazzEventType($page->eventType)) {
                $this->normalizeJazzSectionMedia($section, $sectionType);
            }

            if ($this->isYummyEventType($page->eventType)) {
                $this->normalizeYummySectionMedia($section, $sectionType);
            }
        }

        $page->sections = $sections;

        return $page;
    }

    // This builds the extra runtime data needed by the shared homepage sections.
    private function buildPageContext(Page $page): array
    {
        return strtolower(trim((string) ($page->slug ?? ''))) === 'home'
            ? $this->buildHomePageContext()
            : [];
    }

    // This collects the live homepage metrics and location filter data from the shared DB.
    private function buildHomePageContext(): array
    {
        $eventService = new EventService();
        $sessionRepository = new SessionRepository();
        $locationRepository = new LocationRepository();
        $events = $eventService->findAll();
        $eventMap = [];
        $eventTypeNames = [];

        foreach ($events as $event) {
            if (($event->id ?? 0) <= 0) {
                continue;
            }

            $eventMap[$event->id] = $event;
            $eventTypeName = $this->resolveHomeEventTypeName($event->eventTypeName);
            if ($eventTypeName !== '') {
                $eventTypeNames[$eventTypeName] = $eventTypeName;
            }
        }

        $sessions = $sessionRepository->findByEventIds(array_keys($eventMap));
        $allLocations = $locationRepository->findAll();
        $days = [];
        $locationEventTypes = [];
        $usedLocationIds = [];

        foreach ($sessions as $session) {
            $days[$session->sessionDate] = $session->sessionDate;
            $event = $eventMap[$session->eventId] ?? null;
            $eventTypeName = $this->resolveHomeEventTypeName($event?->eventTypeName ?? null);

            if ($eventTypeName === '' || ($session->locationId ?? 0) <= 0) {
                continue;
            }

            $usedLocationIds[$session->locationId] = true;
            $locationEventTypes[$session->locationId][$eventTypeName] = $eventTypeName;
        }

        $locations = array_values(array_filter(
            $allLocations,
            static fn(\App\Models\Location $location): bool => isset($usedLocationIds[$location->id ?? 0]),
        ));

        return [
            'dayCount' => count($days),
            'eventTypeCount' => count($eventTypeNames),
            'venueCount' => count($locations),
            'filters' => $this->resolveHomeFilterOrder(array_values($eventTypeNames)),
            'locations' => $this->buildHomeLocationCards($locations, $locationEventTypes),
        ];
    }

    // This maps live location rows into filterable homepage cards.
    private function buildHomeLocationCards(array $locations, array $locationEventTypes): array
    {
        return array_map(
            function (\App\Models\Location $location) use ($locationEventTypes): array {
                return [
                    'id' => $location->id,
                    'name' => $location->name,
                    'address' => $location->fullAddress(),
                    'tags' => $this->resolveHomeFilterOrder(array_values($locationEventTypes[$location->id] ?? [])),
                ];
            },
            $locations
        );
    }

    // This keeps the homepage filter order stable regardless of DB row order.
    private function resolveHomeFilterOrder(array $filters): array
    {
        $preferredOrder = ['Jazz', 'Dance', 'Yummy', 'Stories', 'History'];
        $lookup = array_fill_keys($filters, true);
        $ordered = [];

        foreach ($preferredOrder as $label) {
            if (isset($lookup[$label])) {
                $ordered[] = $label;
                unset($lookup[$label]);
            }
        }

        foreach (array_keys($lookup) as $label) {
            $ordered[] = $label;
        }

        return $ordered;
    }

    // This normalizes one event type label for homepage filters and counts.
    private function resolveHomeEventTypeName(?string $eventTypeName): string
    {
        $value = trim((string) $eventTypeName);

        return match (strtolower($value)) {
            'jazz' => 'Jazz',
            'dance' => 'Dance',
            'yummy' => 'Yummy',
            'stories' => 'Stories',
            'history' => 'History',
            default => $value,
        };
    }
    /**
     * @param SectionType $type
     * @param int $eventId
     * @param ?string $eventType
     * @return array<string, mixed>
     */
    private function enrichSection(SectionType $type, int $eventId, ?string $eventType = null, string $pageSlug = '', array $pageContext = []): array
    {
        if ($pageSlug === 'home') {
            return match ($type) {
                SectionType::AboutSection => [
                    'dayCount' => (int) ($pageContext['dayCount'] ?? 0),
                    'eventTypeCount' => (int) ($pageContext['eventTypeCount'] ?? 0),
                    'venueCount' => (int) ($pageContext['venueCount'] ?? 0),
                ],
                SectionType::Locations => [
                    'filters' => is_array($pageContext['filters'] ?? null) ? $pageContext['filters'] : [],
                    'locations' => is_array($pageContext['locations'] ?? null) ? $pageContext['locations'] : [],
                ],
                default => [],
            };
        }

        return match ($type) {
            SectionType::HeroBanner,
            SectionType::AboutSection,
            SectionType::About,
            SectionType::HowItWorks,
            SectionType::Chef,
            SectionType::JazzCard,
            SectionType::YummyCard,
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
            SectionType::Gallery => $this->buildGallery($eventId, $eventType),
            SectionType::SessionsTiming => $this->buildSessions($eventId),
            SectionType::Pricing => $this->buildPricing($eventId),
            SectionType::Reservation => $this->buildReservation($eventId),

            SectionType::RestaurantCards => $this->buildRestaurantCards(),

            SectionType::ArtistOverview => $this->buildArtistOverview($eventType),
            SectionType::ArtistsSection => $this->buildDanceArtists(),
            SectionType::AlbumsHighlights => $this->buildAlbumHighlights($eventId, $eventType),
            SectionType::EventMeta => $this->buildEventMeta($eventId),
            SectionType::EventDescription => $this->buildEventDescription($eventId),

            SectionType::ProgramSection => $this->buildDanceProgram(),
            SectionType::StoryCards => $this->buildEventTypeCards('Stories'),
            SectionType::DanceCard => $this->buildEventTypeCards('Dance'),
            SectionType::HistoryCards => $this->buildEventTypeCards('History'),
            SectionType::FestivalPasses => $this->buildFestivalPasses($eventId, $eventType),

            SectionType::ArtistHero,
            SectionType::ArtistTracks,
            SectionType::ArtistCareer,
            SectionType::ArtistSchedule,
            SectionType::ArtistGallery,
            SectionType::ArtistPlatforms => [],

                        SectionType::HistoryHeroBanner,
            SectionType::HistoryAbout,
            SectionType::HistoryExplore,
            SectionType::HistoryStroll,
            SectionType::HistoryDetailHero,
            SectionType::HistoryDetailExplore,
            SectionType::HistoryDetailSignificance,
            SectionType::HistoryDetailRelevance,
            SectionType::HistoryDetailLocation => [],
            SectionType::HistoryLocations => $this->buildHistoryLocations(),
            SectionType::HistoryTickets => $this->buildHistoryTickets(),

            default => [],
        };
    }

    private function buildHero(int $eventId, ?string $eventType = null): array
    {
        $eventService = new EventService();
        $imageService = new ImageService();

        $event = $eventService->findById($eventId);

        $cardImage = $imageService->findOneByEventAndType($eventId, 'card_image');
        $heroSectionBg = $imageService->findOneByEventAndType($eventId, 'hero_section_bg');
        $detailHeroImage = $imageService->findOneByEventAndType($eventId, 'detail_hero');

        $rawHeroPath =
            $detailHeroImage?->fileName
            ?? $cardImage?->fileName
            ?? $event?->hero_image
            ?? $heroSectionBg?->fileName
            ?? '';

        $detailHeroPath = $rawHeroPath;

        if ($this->isJazzEventType($eventType)) {
            $detailHeroPath = $this->resolveLegacyAssetPath(
                $rawHeroPath,
                '/assets/jazz/events',
                '/assets/jazz/events/default-hero.png'
            );
        } else {
            $detailHeroPath = $this->normalizeStoredImagePath($rawHeroPath);
        }

        $data = [
            'event' => $event,
            'detail_hero' => $detailHeroPath,
            'videoUrl' => $event?->promo_video_url ?? '',
        ];

        if ($eventType !== null && strcasecmp($eventType, 'yummy') === 0) {
            $hero = $eventService->getHero($eventId);
            $data['hero'] = $hero === null
                ? null
                : new \App\Models\Yummy\YummyHero(
                    title: $hero->title,
                    heroImage: $this->normalizeStoredImagePath($hero->heroImage !== '' ? $hero->heroImage : $rawHeroPath),
                    address: $hero->address,
                    city: $hero->city,
                    sessionCount: $hero->sessionCount,
                    cuisines: $hero->cuisines,
                );
        }

        return $data;
    }

    private function buildAbout(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
        ];
    }

    private function buildGallery(int $eventId, ?string $eventType = null): array
    {
        $images = (new ImageService())->findByEventAndTypes($eventId, [
            'gallery_1',
            'gallery_2',
            'gallery_3',
            'restaurant_entrance',
            'interior_seating_area',
            'decoration',
            'dish',
        ]);

        if ($this->isJazzEventType($eventType)) {
            $images = array_map(
                fn($image) => (object) [
                    'id' => $image->id ?? null,
                    'eventId' => $image->eventId ?? null,
                    'imageType' => $image->imageType ?? null,
                    'altText' => $image->altText ?? null,
                    'sortOrder' => $image->sortOrder ?? 0,
                    'fileName' => $this->resolveLegacyAssetPath(
                        $image->fileName ?? '',
                        '/assets/jazz/events/gallery'
                    ),
                ],
                $images
            );
        } elseif ($this->isYummyEventType($eventType)) {
            $images = array_map(
                fn($image) => (object) [
                    'id' => $image->id ?? null,
                    'eventId' => $image->eventId ?? null,
                    'imageType' => $image->imageType ?? null,
                    'altText' => $image->altText ?? null,
                    'sortOrder' => $image->sortOrder ?? 0,
                    'fileName' => $this->normalizeStoredImagePath($image->fileName ?? ''),
                ],
                $images
            );
        }

        return [
            'images' => $images,
        ];
    }

    private function buildSessions(int $eventId): array
    {
        $sessionService = new SessionService();
        $image = (new ImageService())->findOneByEventAndType($eventId, 'sessions_timing_image');

        return [
            'sessions' => $sessionService->findByEventIdWithLocation($eventId),
            'image' => $image === null
                ? null
                : (object) [
                    'id' => $image->id,
                    'eventId' => $image->eventId,
                    'imageType' => $image->imageType,
                    'altText' => $image->altText,
                    'sortOrder' => $image->sortOrder,
                    'fileName' => $this->normalizeStoredImagePath($image->fileName),
                ],
        ];
    }

    private function buildPricing(int $eventId): array
    {
        $images = (new ImageService())->findByEventAndTypes($eventId, [
            'pricing_section_img_1',
            'pricing_section_img_2',
            'pricing_section_img_3',
        ]);

        return [
            'prices' => (new TicketService())->findPricingByEventId($eventId),
            'images' => array_map(
                fn($image) => (object) [
                    'id' => $image->id ?? null,
                    'eventId' => $image->eventId ?? null,
                    'imageType' => $image->imageType ?? null,
                    'altText' => $image->altText ?? null,
                    'sortOrder' => $image->sortOrder ?? 0,
                    'fileName' => $this->normalizeStoredImagePath($image->fileName ?? ''),
                ],
                $images
            ),
        ];
    }

    private function buildReservation(int $eventId): array
    {
        $sessionService = new SessionService();

        return [
            'event' => (new EventService())->findById($eventId),
            'sessions' => $sessionService->findByEventIdWithLocation($eventId),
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
        $heroInfo = [];
        foreach ($eventIds as $id) {
            $heroInfo[$id] = $eventService->getHero($id);
        }

        $restaurants = array_map(
            function ($event) use ($images, $sessions, $regularRanges, $heroInfo) {
                $eventId = $event->id;
                $hero = $heroInfo[$eventId] ?? null;
                $cuisineList = $hero && $hero->cuisines !== '' ? array_map('trim', explode(',', $hero->cuisines)) : [];
                $range = $regularRanges[$eventId] ?? ['min' => null, 'max' => null];
                $cardImagePath = trim((string) ($event->hero_image ?? ''));

                if ($cardImagePath === '') {
                    $cardImagePath = (string) ($this->firstImageOfType($images[$eventId] ?? [], 'card_image')?->fileName ?? '');
                }

                $heroImagePath = (string) ($this->firstImageOfType($images[$eventId] ?? [], 'hero_section_bg')?->fileName ?? '');

                return [
                    'id' => $eventId,
                    'title' => $event->title,
                    'slug' => $event->slug,
                    'description' => $event->description,
                    'location' => trim(($hero->address ?? '') . ', ' . ($hero->city ?? '')),
                    'cuisines' => $cuisineList,
                    'hero_image' => $heroImagePath,
                    'card_image' => $cardImagePath,
                    'sessions' => $sessions[$eventId] ?? [],
                    'regular_range' => $range,
                    'min_price' => $range['min'] ?? null,
                    'max_price' => $range['max'] ?? null,
                ];
            },
            $events
        );

        $allCuisines = array_values(array_unique(array_merge(
            ...array_map(
                fn($r) => $r['cuisines'],
                array_filter($restaurants, fn($r) => !empty($r['cuisines']))
            ) ?: []
        )));

        return [
            'restaurants' => $restaurants,
            'filters' => [
                'cuisines' => $allCuisines,
                'prices' => array_filter(array_unique(array_map(
                    fn($r) => $r['min_price'] ?? null,
                    $restaurants
                ))),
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

        $events = $eventService->findByType($eventType ?? 'Jazz');
        $eventIds = array_map(fn($event) => $event->id, $events);

        if (empty($eventIds)) {
            return ['events' => []];
        }

        $sessions = $sessionService->findGroupedByEventIds($eventIds);
        $images = $imageService->findByEventIdsAndTypes($eventIds, ['card_image']);
        $artists = $artistService->findByEventIdsGrouped($eventIds);
        $prices = $ticketService->findMinPriceByEventIds($eventIds);

        $isJazz = $this->isJazzEventType($eventType);

        return [
            'events' => array_map(
                function ($event) use ($images, $sessions, $artists, $prices, $isJazz) {
                    $eventId = $event->id;
                    $eventSessions = array_map(
                        fn($s) => (object) [
                            'sessionDate' => $s->sessionDate,
                            'startTime' => $s->startTime,
                            'endTime' => $s->endTime,
                        ],
                        $sessions[$eventId] ?? []
                    );

                    $eventImages = $images[$eventId] ?? [];
                    $firstCardImage = $eventImages[0] ?? null;
                    $cardImageFile = $firstCardImage?->fileName ?? '';

                    $rawCardImage = trim((string) ($event->hero_image ?? ''));
                    if ($rawCardImage === '') {
                        $rawCardImage = $cardImageFile;
                    }

                    $cardImageUrl = $isJazz
                        ? $this->resolveLegacyAssetPath(
                            $rawCardImage,
                            '/assets/jazz/events',
                            '/assets/jazz/events/default-card.png'
                        )
                        : $this->normalizeStoredImagePath($rawCardImage);

                    $sessionDays = [];
                    $sessionRows = [];

                    foreach ($eventSessions as $session) {
                        $date = new \DateTimeImmutable($session->sessionDate);
                        $sessionDays[] = strtolower($date->format('D'));
                        $sessionRows[] = (object) [
                            'dateLabel' => strtoupper($date->format('D d M')),
                            'timeLabel' => substr((string) $session->startTime, 0, 5) . ' - ' . substr((string) $session->endTime, 0, 5),
                        ];
                    }

                    return (object) [
                        'id' => $eventId,
                        'title' => $event->title,
                        'slug' => $event->slug,
                        'description' => $event->description,
                        'descriptionPlain' => \App\Services\Cms\Text\CmsTextSanitizer::toPlainText((string) ($event->description ?? '')),
                        'cardImage' => $firstCardImage ? (object) ['fileName' => $cardImageFile] : null,
                        'cardImageUrl' => $cardImageUrl,
                        'sessions' => $eventSessions,
                        'sessionRows' => $sessionRows,
                        'sessionDaysAttr' => implode(' ', array_values(array_unique($sessionDays))),
                        'artists' => $artists[$eventId] ?? [],
                        'minPrice' => $prices[$eventId] ?? null,
                        'priceLabel' => (($prices[$eventId] ?? null) !== null && (float) $prices[$eventId] > 0)
                            ? 'â‚¬' . number_format((float) $prices[$eventId], 2)
                            : 'FREE',
                        'detailUrl' => '/jazz/' . urlencode((string) $event->slug),
                        'programUrl' => $this->eventCartHref($eventId),
                    ];
                },
                $events
            ),
        ];
    }

    private function buildDanceArtists(): array
    {
        return [
            'artists' => (new ArtistService())->findForDanceCms(),
        ];
    }

    private function buildAlbumHighlights(int $eventId, ?string $eventType = null): array
    {
        $albums = (new ArtistService())->findAlbumsByEventId($eventId);

        if ($this->isJazzEventType($eventType)) {
            $albums = array_map(
                fn($album) => (object) [
                    'id' => $album->id ?? null,
                    'artistId' => $album->artistId ?? null,
                    'title' => $album->title ?? '',
                    'releaseDate' => $album->releaseDate ?? null,
                    'description' => $album->description ?? null,
                    'coverImage' => $this->resolveLegacyAssetPath(
                        $album->coverImage ?? '',
                        '/assets/jazz/albums'
                    ),
                    'listenUrl' => $album->listenUrl ?? null,
                    'sortOrder' => $album->sortOrder ?? 0,
                    'buttonText' => $album->buttonText ?? null,
                    'artistName' => $album->artistName ?? null,
                ],
                $albums
            );
        }

        return [
            'albums' => $albums,
        ];
    }

    private function buildEventMeta(int $eventId): array
    {
        $sessionRepo = new SessionRepository();
        $locationRepo = new LocationRepository();
        $hallRepo = new HallRepository();
        $ticketService = new TicketService();
        $eventService = new EventService();

        $sessions = $sessionRepo->findByEventId($eventId);
        $prices = $ticketService->findMinPriceByEventIds([$eventId]);
        $hallIds = array_filter(
            array_map(fn($s) => $s->hallId, $sessions),
            fn($id) => $id !== null
        );
        $halls = !empty($hallIds) ? $hallRepo->findByIds($hallIds) : [];

        $enrichedSessions = array_map(function ($session) use ($locationRepo, $halls, $prices) {
            $location = $locationRepo->findById($session->locationId);
            $hall = $session->hallId !== null ? ($halls[$session->hallId] ?? null) : null;
            $date = new \DateTimeImmutable($session->sessionDate);
            $price = (float) ($prices[$session->eventId] ?? 0);

            $locationLabel = '';
            if (!empty($hall?->name)) {
                $locationLabel = $hall->name;
            } elseif (!empty($location?->name)) {
                $locationLabel = $location->name;
            }

            return (object) [
                'id' => $session->id,
                'eventId' => $session->eventId,
                'sessionDate' => $session->sessionDate,
                'startTime' => $session->startTime,
                'endTime' => $session->endTime,
                'dayLabel' => $date->format('l'),
                'dateLabel' => $date->format('d F Y'),
                'startTimeLabel' => substr((string) $session->startTime, 0, 5),
                'endTimeLabel' => substr((string) $session->endTime, 0, 5),
                'language' => $session->language,
                'minPrice' => $prices[$session->eventId] ?? null,
                'priceLabel' => $price <= 0 ? 'FREE' : 'â‚¬' . number_format($price, 2),
                'locationLabel' => $locationLabel,
                'location' => $location ? (object) ['name' => $location->name] : null,
                'hall' => $hall ? (object) ['name' => $hall->name] : null,
            ];
        }, $sessions);

        return [
            'event' => $eventService->findById($eventId),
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

    /**
     * Builds the shared public cart entry URL for one event.
     */
    private function eventCartHref(int $eventId): string
    {
        return $eventId > 0
            ? '/cart?event=' . urlencode((string) $eventId)
            : '/cart';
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
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'card_image' => $event->hero_image ?? '/assets/dance/events/default.jpg',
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

    private function buildFestivalPasses(int $eventId, ?string $eventType = null): array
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
        $event = (new EventService())->findById($eventId);

                foreach ($passes as $pass) {
            $pass->imageUrl = $this->resolveFestivalPassImagePath($pass->imageUrl ?? '', $eventType);
        }

        return [
            'event' => $event,
            'passes' => $passes,
        ];
    }

    // Builds the live History venue cards from the stored History detail pages and events.
    private function buildHistoryLocations(): array
    {
        $historyPages = array_values(array_filter(
            $this->pageRepo->findAll(),
            static fn(Page $page): bool => $page->pageDefinitionCode === 'detail-history-event' && ($page->eventId ?? 0) > 0,
        ));

        if ($historyPages === []) {
            return ['locations' => []];
        }

        $eventIds = array_values(array_map(
            static fn(Page $page): int => (int) $page->eventId,
            $historyPages,
        ));
        $eventsById = (new EventService())->findByIds($eventIds);
        $sessionsByEventId = (new SessionService())->findGroupedByEventIds($eventIds, 1);
        $locationIds = [];

        foreach ($sessionsByEventId as $sessions) {
            $firstSession = $sessions[0] ?? null;
            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        $locationsById = (new LocationRepository())->findByIds(array_values(array_unique($locationIds)));
        $items = [];

        foreach ($historyPages as $historyPage) {
            $event = $eventsById[(int) $historyPage->eventId] ?? null;
            if ($event === null) {
                continue;
            }

            $sections = $historyPage->id !== null ? $this->sectionRepo->findByPageId($historyPage->id) : [];
            $detailHeroSection = $this->findSectionByType($sections, 'history_detail_hero');
            $detailLocationSection = $this->findSectionByType($sections, 'history_detail_location');
            $locationPayload = $this->decodeSectionPayload($detailLocationSection?->content ?? null);
            $firstSession = ($sessionsByEventId[(int) $historyPage->eventId] ?? [])[0] ?? null;
            $location = $firstSession?->locationId !== null ? ($locationsById[(int) $firstSession->locationId] ?? null) : null;

            $items[] = [
                'title' => trim((string) ($historyPage->title ?? $event->title)),
                'slug' => trim((string) ($historyPage->slug ?? $event->slug)),
                'subtitle' => $this->historySubtitle((string) ($event->description ?? '')),
                'address' => $location?->fullAddress() ?? '',
                'imageUrl' => $this->resolveHistoryMediaPath((string) ($detailHeroSection?->imageUrl ?? $event->hero_image ?? '')),
                'lat' => (float) ($locationPayload['lat'] ?? 0),
                'lng' => (float) ($locationPayload['lng'] ?? 0),
                'zoom' => (int) ($locationPayload['zoom'] ?? 17),
                'hasMap' => isset($locationPayload['lat'], $locationPayload['lng']),
            ];
        }

        return ['locations' => $items];
    }

    // Builds the live History ticket and schedule data from the shared sessions and pricing rows.
    private function buildHistoryTickets(): array
    {
        $events = (new EventService())->findByType('History');
        $eventIds = array_values(array_filter(array_map(static fn($event): ?int => $event->id, $events)));

        if ($eventIds === []) {
            return ['ticketCards' => [], 'sessions' => [], 'eventId' => 0];
        }

        $sessionsByEventId = (new SessionService())->findGroupedByEventIds($eventIds, 100);
        $mainEventId = $this->resolveHistoryScheduleEventId($events, $sessionsByEventId);
        $historySessions = $mainEventId > 0 ? ($sessionsByEventId[$mainEventId] ?? []) : [];
        $ticketPrices = $mainEventId > 0 ? (new TicketService())->findPricingByEventId($mainEventId) : [];

        return [
            'eventId' => $mainEventId,
            'ticketCards' => $this->buildHistoryTicketCards($ticketPrices),
            'sessions' => array_map(fn($session) => $this->mapHistorySessionRow($session), $historySessions),
        ];
    }

    /**
     * @param array<int, array<int, \App\Models\Session>> $sessionsByEventId
     */
    // Resolves the History event that owns the public tour schedule.
    private function resolveHistoryScheduleEventId(array $events, array $sessionsByEventId): int
    {
        $selectedEventId = 0;
        $largestSchedule = -1;

        foreach ($events as $event) {
            $eventId = (int) ($event->id ?? 0);
            $sessionCount = count($sessionsByEventId[$eventId] ?? []);

            if ($sessionCount > $largestSchedule) {
                $largestSchedule = $sessionCount;
                $selectedEventId = $eventId;
            }
        }

        return $selectedEventId;
    }

    // Maps one History session into the public landing-page schedule row.
    private function mapHistorySessionRow($session): array
    {
        $date = new \DateTimeImmutable($session->sessionDate);

        return [
            'id' => (int) $session->id,
            'dayLabel' => $date->format('l'),
            'dateLabel' => $date->format('d M Y'),
            'timeLabel' => substr((string) $session->startTime, 0, 5) . ' - ' . substr((string) $session->endTime, 0, 5),
            'language' => trim((string) ($session->language ?? '')),
            'availableSeats' => (int) ($session->availableSeats ?? 0),
            'totalSeats' => (int) ($session->totalSeats ?? 0),
        ];
    }

    // Builds the public History ticket cards from the shared ticket-type prices.
    private function buildHistoryTicketCards(array $ticketPrices): array
    {
        $cards = [];

        foreach ($ticketPrices as $ticketPrice) {
            $ticketTypeId = (int) ($ticketPrice->ticketTypeId ?? 0);
            if ($ticketTypeId <= 0 || isset($cards[$ticketTypeId])) {
                continue;
            }

            $ticketType = trim((string) ($ticketPrice->ticketType ?? 'Ticket'));
            $isFamily = str_contains(strtolower($ticketType), 'family');
            $cards[$ticketTypeId] = [
                'title' => $ticketType,
                'priceLabel' => '€' . number_format((float) $ticketPrice->price, 2),
                'note' => $isFamily ? 'Up to 4 people' : 'Per person',
                'spotLabel' => $isFamily ? '4 spots per ticket' : '1 spot per ticket',
            ];
        }

        return array_values($cards);
    }

    // Resolves one stored History media value into a public asset or upload path.
    private function resolveHistoryMediaPath(string $path): string
    {
        return $this->resolveLegacyAssetPath($path, '/assets/history');
    }

    // Resolves one stored festival-pass image value into its public path.
    private function resolveFestivalPassImagePath(string $path, ?string $eventType): string
    {
        if ($path === '') {
            return '';
        }

        if ($this->isRenderablePath($path)) {
            return $path;
        }

        return match (strtolower((string) $eventType)) {
            'jazz' => '/assets/jazz/passes/' . ltrim($path, '/'),
            'dance' => '/assets/dance/passes/' . ltrim($path, '/'),
            default => '/uploads/' . ltrim($path, '/'),
        };
    }

    /**
     * @param PageSection[] $sections
     */
    // Finds one section of the selected type from a stored page section list.
    private function findSectionByType(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    /** @return array<string, mixed> */
    // Decodes one structured section payload into a simple associative array.
    private function decodeSectionPayload(?string $content): array
    {
        $trimmed = trim((string) $content);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    // Builds the short History venue subtitle shown on the landing cards.
    private function historySubtitle(string $description): string
    {
        $plain = trim(\App\Services\Cms\Text\CmsTextSanitizer::toPlainText($description));

        if ($plain === '') {
            return '';
        }

        return mb_strlen($plain) > 90 ? mb_substr($plain, 0, 87) . '...' : $plain;
    }

    private function normalizeJazzSectionMedia(PageSection $section, SectionType $sectionType): void
    {
        $section->imageUrl = match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::Hero => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/jazz',
                '/assets/jazz/header_image.png'
            ),

            SectionType::AboutSection,
            SectionType::About => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/jazz',
                '/assets/jazz/jazz_about.png'
            ),

            default => $section->imageUrl,
        };
    }

    private function normalizeYummySectionMedia(PageSection $section, SectionType $sectionType): void
    {
        $section->imageUrl = match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::HowItWorks,
            SectionType::Chef => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/yummy'
            ),
            default => $section->imageUrl,
        };
    }

    private function isJazzEventType(?string $eventType): bool
    {
        return $eventType !== null && strcasecmp($eventType, 'jazz') === 0;
    }

    private function isYummyEventType(?string $eventType): bool
    {
        return $eventType !== null && strcasecmp($eventType, 'yummy') === 0;
    }

    private function resolveLegacyAssetPath(?string $path, string $legacyPrefix, ?string $fallback = null): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            $value = trim((string) $fallback);
        }

        if ($value === '') {
            return '';
        }

        if ($this->isRenderablePath($value)) {
            return $value;
        }

        return rtrim($legacyPrefix, '/') . '/' . ltrim($value, '/');
    }

    private function isRenderablePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, '//')
            || str_starts_with($path, 'data:');
    }

    private function normalizeStoredImagePath(?string $path): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            return '';
        }

        if ($this->isRenderablePath($value)) {
            return $value;
        }

        return '/uploads/' . ltrim($value, '/');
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




