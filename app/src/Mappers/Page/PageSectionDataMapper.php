<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Story\StorySchedulePageData;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Cms\Text\CmsTextSanitizer;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageSectionDataMapper
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?PageAssetPathMapper $assetPathMapper = null,
        private ?PageEventSectionMapper $eventSectionMapper = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
        $this->eventSectionMapper = $eventSectionMapper ?? new PageEventSectionMapper(
            pageRepository: $this->pageRepository,
            assetPathMapper: $this->assetPathMapper,
        );
    }

    // This enriches one shared DB page section and uses the mapper classes for runtime data.
    public function map(Page $page, PageSection $section): PageSection
    {
        $sectionType = SectionType::tryFrom($section->sectionType);

        if ($sectionType === null) {
            return $section;
        }

        $sectionData = $this->resolveSectionData($page, $sectionType);
        $section->data = $sectionData;

        if (is_array($sectionData)) {
            $section->enrichWithData($sectionData);
        }

        $this->assetPathMapper->normalizeSectionMedia($page, $section, $sectionType);

        return $section;
    }

    // This builds the Story schedule page data and uses the mapper class for the grouped schedule rows.
    public function buildStorySchedulePageData(Page $page): StorySchedulePageData
    {
        return new StorySchedulePageData(
            page: $page,
            groups: $this->eventSectionMapper->buildScheduleGroups(),
        );
    }

    // This resolves the runtime section data for one public page section.
    private function resolveSectionData(Page $page, SectionType $type): mixed
    {
        if (strtolower(trim((string) $page->slug)) === 'home') {
            return $this->buildHomeSectionData($type);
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
            SectionType::Stats,
            SectionType::StoryInfo,
            SectionType::StoryInfoPanels,
            SectionType::StoryHighlights,
            SectionType::ArtistHero,
            SectionType::ArtistTracks,
            SectionType::ArtistCareer,
            SectionType::ArtistSchedule,
            SectionType::ArtistGallery,
            SectionType::ArtistPlatforms,
            SectionType::HistoryHeroBanner,
            SectionType::HistoryAbout,
            SectionType::HistoryExplore,
            SectionType::HistoryStroll,
            SectionType::HistoryDetailHero,
            SectionType::HistoryDetailExplore,
            SectionType::HistoryDetailSignificance,
            SectionType::HistoryDetailRelevance,
            SectionType::HistoryDetailLocation => [],
            SectionType::Hero,
            SectionType::EventHero => $this->buildHero((int) $page->eventId, $page->eventType),
            SectionType::AboutUs => $this->buildAbout((int) $page->eventId),
            SectionType::Gallery => $this->buildGallery((int) $page->eventId, $page->eventType),
            SectionType::SessionsTiming => $this->buildSessions((int) $page->eventId),
            SectionType::Pricing => $this->buildPricing((int) $page->eventId),
            SectionType::Reservation => $this->buildReservation((int) $page->eventId),
            SectionType::RestaurantCards => $this->buildRestaurantCards(),
            SectionType::ArtistOverview => $this->buildArtistOverview($page->eventType),
            SectionType::ArtistsSection => $this->buildDanceArtists(),
            SectionType::AlbumsHighlights => $this->buildAlbumHighlights((int) $page->eventId, $page->eventType),
            SectionType::EventMeta => $this->buildEventMeta((int) $page->eventId),
            SectionType::EventDescription => $this->buildEventDescription((int) $page->eventId),
            SectionType::ProgramSection => $this->buildDanceProgram(),
            SectionType::StoryCards => $this->eventSectionMapper->buildLandingCards(),
            SectionType::StoryMediaSchedule => $this->eventSectionMapper->buildDetailSectionData((int) $page->eventId),
            SectionType::DanceCard => $this->buildEventTypeCards('Dance'),
            SectionType::HistoryCards => $this->buildEventTypeCards('History'),
            SectionType::FestivalPasses => $this->buildFestivalPasses((int) $page->eventId, $page->eventType),
            SectionType::HistoryLocations => $this->buildHistoryLocations(),
            SectionType::HistoryTickets => $this->buildHistoryTickets(),
            default => [],
        };
    }

    // This resolves the homepage runtime section data from the live shared page context.
    private function buildHomeSectionData(SectionType $type): array
    {
        $context = $this->buildHomePageContext();

        return match ($type) {
            SectionType::AboutSection => [
                'dayCount' => $context['dayCount'],
                'eventTypeCount' => $context['eventTypeCount'],
                'venueCount' => $context['venueCount'],
            ],
            SectionType::Locations => [
                'filters' => $context['filters'],
                'locations' => $context['locations'],
            ],
            default => [],
        };
    }

    // This collects the live homepage metrics and location cards from the shared public data.
    private function buildHomePageContext(): array
    {
        $events = (new EventService())->findAll();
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

        $sessions = (new SessionRepository())->findByEventIds(array_keys($eventMap));
        $allLocations = (new LocationRepository())->findAll();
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
            static fn($location): bool => isset($usedLocationIds[$location->id ?? 0]),
        ));

        return [
            'dayCount' => count($days),
            'eventTypeCount' => count($eventTypeNames),
            'venueCount' => count($locations),
            'filters' => $this->resolveHomeFilterOrder(array_values($eventTypeNames)),
            'locations' => $this->buildHomeLocationCards($locations, $locationEventTypes),
        ];
    }

    // This maps the live homepage locations into filterable homepage location cards.
    private function buildHomeLocationCards(array $locations, array $locationEventTypes): array
    {
        return array_map(
            fn($location): array => [
                'id' => $location->id,
                'name' => $location->name,
                'address' => $location->fullAddress(),
                'tags' => $this->resolveHomeFilterOrder(array_values($locationEventTypes[$location->id] ?? [])),
            ],
            $locations
        );
    }

    // This keeps the homepage filter order stable regardless of database row order.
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

    // This normalizes one homepage event type label for the homepage counters and filters.
    private function resolveHomeEventTypeName(?string $eventTypeName): string
    {
        return match (strtolower(trim((string) $eventTypeName))) {
            'jazz' => 'Jazz',
            'dance' => 'Dance',
            'yummy' => 'Yummy',
            'stories' => 'Stories',
            'history' => 'History',
            default => trim((string) $eventTypeName),
        };
    }

    // This builds the shared event hero data using the live event and image records.
    private function buildHero(int $eventId, ?string $eventType): array
    {
        $eventService = new EventService();
        $imageService = new ImageService();
        $event = $eventService->findById($eventId);
        $cardImage = $imageService->findOneByEventAndType($eventId, 'card_image');
        $heroSectionBg = $imageService->findOneByEventAndType($eventId, 'hero_section_bg');
        $detailHeroImage = $imageService->findOneByEventAndType($eventId, 'detail_hero');
        $rawHeroPath = $detailHeroImage?->fileName
            ?? $cardImage?->fileName
            ?? $event?->hero_image
            ?? $heroSectionBg?->fileName
            ?? '';

        $data = [
            'event' => $event,
            'detail_hero' => $this->assetPathMapper->normalizeHeroPath($rawHeroPath, $eventType),
            'videoUrl' => $event?->promo_video_url ?? '',
        ];

        if ($this->assetPathMapper->isYummyEventType($eventType)) {
            $hero = $eventService->getHero($eventId);
            $data['hero'] = $hero === null
                ? null
                : new \App\Models\Yummy\YummyHero(
                    title: $hero->title,
                    heroImage: $this->assetPathMapper->normalizeStoredImagePath($hero->heroImage !== '' ? $hero->heroImage : $rawHeroPath),
                    address: $hero->address,
                    city: $hero->city,
                    sessionCount: $hero->sessionCount,
                    cuisines: $hero->cuisines,
                );
        }

        return $data;
    }

    // This builds the shared about section event data from the live event row.
    private function buildAbout(int $eventId): array
    {
        return ['event' => (new EventService())->findById($eventId)];
    }

    // This builds the shared gallery section image list from the live image rows.
    private function buildGallery(int $eventId, ?string $eventType): array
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

        return [
            'images' => $this->assetPathMapper->normalizeGalleryImages($images, $eventType),
        ];
    }

    // This builds the shared sessions section data from the live sessions and timing image.
    private function buildSessions(int $eventId): array
    {
        $image = (new ImageService())->findOneByEventAndType($eventId, 'sessions_timing_image');

        return [
            'sessions' => (new SessionService())->findByEventIdWithLocation($eventId),
            'image' => $image === null ? null : (object) [
                'id' => $image->id,
                'eventId' => $image->eventId,
                'imageType' => $image->imageType,
                'altText' => $image->altText,
                'sortOrder' => $image->sortOrder,
                'fileName' => $this->assetPathMapper->normalizeStoredImagePath($image->fileName),
            ],
        ];
    }

    // This builds the shared pricing section data from the live ticket prices and pricing images.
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
                    'fileName' => $this->assetPathMapper->normalizeStoredImagePath($image->fileName ?? ''),
                ],
                $images
            ),
        ];
    }

    // This builds the shared reservation section data from the live event and session records.
    private function buildReservation(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
            'sessions' => (new SessionService())->findByEventIdWithLocation($eventId),
        ];
    }

    // This builds the Yummy restaurant card section data from the live Yummy event records.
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
                    $cardImagePath = (string) ($this->assetPathMapper->firstImageOfType($images[$eventId] ?? [], 'card_image')?->fileName ?? '');
                }

                $heroImagePath = (string) ($this->assetPathMapper->firstImageOfType($images[$eventId] ?? [], 'hero_section_bg')?->fileName ?? '');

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
                fn($restaurant) => $restaurant['cuisines'],
                array_filter($restaurants, fn($restaurant) => !empty($restaurant['cuisines']))
            ) ?: []
        )));

        return [
            'restaurants' => $restaurants,
            'filters' => [
                'cuisines' => $allCuisines,
                'prices' => array_filter(array_unique(array_map(
                    fn($restaurant) => $restaurant['min_price'] ?? null,
                    $restaurants
                ))),
            ],
        ];
    }

    // This builds the Jazz artist overview cards from the live Jazz event, session, artist, and image rows.
    private function buildArtistOverview(?string $eventType): array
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
        $isJazz = $this->assetPathMapper->isJazzEventType($eventType);

        return [
            'events' => array_map(
                function ($event) use ($images, $sessions, $artists, $prices, $isJazz) {
                    $eventId = $event->id;
                    $eventSessions = array_map(
                        fn($session) => (object) [
                            'sessionDate' => $session->sessionDate,
                            'startTime' => $session->startTime,
                            'endTime' => $session->endTime,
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
                        ? $this->assetPathMapper->resolveLegacyAssetPath(
                            $rawCardImage,
                            '/assets/jazz/events',
                            '/assets/jazz/events/default-card.png'
                        )
                        : $this->assetPathMapper->normalizeStoredImagePath($rawCardImage);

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
                        'descriptionPlain' => CmsTextSanitizer::toPlainText((string) ($event->description ?? '')),
                        'cardImage' => $firstCardImage ? (object) ['fileName' => $cardImageFile] : null,
                        'cardImageUrl' => $cardImageUrl,
                        'sessions' => $eventSessions,
                        'sessionRows' => $sessionRows,
                        'sessionDaysAttr' => implode(' ', array_values(array_unique($sessionDays))),
                        'artists' => $artists[$eventId] ?? [],
                        'minPrice' => $prices[$eventId] ?? null,
                        'priceLabel' => (($prices[$eventId] ?? null) !== null && (float) $prices[$eventId] > 0)
                            ? 'EUR ' . number_format((float) $prices[$eventId], 2)
                            : 'FREE',
                        'detailUrl' => '/jazz/' . urlencode((string) $event->slug),
                        'programUrl' => $this->eventCartHref((int) $eventId),
                    ];
                },
                $events
            ),
        ];
    }

    // This builds the Dance artist listing data from the shared Dance artist service.
    private function buildDanceArtists(): array
    {
        return ['artists' => (new ArtistService())->findForDanceCms()];
    }

    // This builds the Jazz album highlight data from the live artist album records.
    private function buildAlbumHighlights(int $eventId, ?string $eventType): array
    {
        $albums = (new ArtistService())->findAlbumsByEventId($eventId);

        if ($this->assetPathMapper->isJazzEventType($eventType)) {
            $albums = array_map(
                fn($album) => (object) [
                    'id' => $album->id ?? null,
                    'artistId' => $album->artistId ?? null,
                    'title' => $album->title ?? '',
                    'releaseDate' => $album->releaseDate ?? null,
                    'description' => $album->description ?? null,
                    'coverImage' => $this->assetPathMapper->resolveLegacyAssetPath(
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

        return ['albums' => $albums];
    }

    // This builds the shared event-meta section data from the live sessions, halls, and prices.
    private function buildEventMeta(int $eventId): array
    {
        $sessionRepo = new SessionRepository();
        $locationRepo = new LocationRepository();
        $hallRepo = new HallRepository();
        $ticketService = new TicketService();
        $sessions = $sessionRepo->findByEventId($eventId);
        $prices = $ticketService->findMinPriceByEventIds([$eventId]);
        $hallIds = array_filter(
            array_map(fn($session) => $session->hallId, $sessions),
            fn($id) => $id !== null
        );
        $halls = !empty($hallIds) ? $hallRepo->findByIds($hallIds) : [];
        $enrichedSessions = array_map(function ($session) use ($locationRepo, $halls, $prices) {
            $location = $locationRepo->findById($session->locationId);
            $hall = $session->hallId !== null ? ($halls[$session->hallId] ?? null) : null;
            $date = new \DateTimeImmutable($session->sessionDate);
            $price = (float) ($prices[$session->eventId] ?? 0);
            $locationLabel = !empty($hall?->name) ? $hall->name : ($location?->name ?? '');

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
                'priceLabel' => $price <= 0 ? 'FREE' : 'EUR ' . number_format($price, 2),
                'locationLabel' => $locationLabel,
                'location' => $location ? (object) ['name' => $location->name] : null,
                'hall' => $hall ? (object) ['name' => $hall->name] : null,
            ];
        }, $sessions);

        return [
            'event' => (new EventService())->findById($eventId),
            'sessions' => $enrichedSessions,
            'min_price' => $prices[$eventId] ?? null,
        ];
    }

    // This builds the shared event-description section data from the live event and artist rows.
    private function buildEventDescription(int $eventId): array
    {
        return [
            'event' => (new EventService())->findById($eventId),
            'artists' => (new ArtistService())->findByEventId($eventId),
        ];
    }

    // This builds the generic event card data used by the shared public landing-card sections.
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

    // This builds the Dance landing program cards from the live dance events and artists.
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

            if ($firstSession === null) {
                continue;
            }

            $eventArtists = $artists[$event->id] ?? [];
            $locationName = isset($locations[$firstSession->locationId])
                ? $locations[$firstSession->locationId]->name
                : 'Venue';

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

        return ['cards' => $cards];
    }

    // This builds the festival-pass section data from the live event-type pass records.
    private function buildFestivalPasses(int $eventId, ?string $eventType): array
    {
        $eventTypeId = [
            'Jazz' => 1,
            'Yummy' => 2,
            'Dance' => 3,
            'Stories' => 4,
            'History' => 5,
        ][$eventType] ?? null;

        if ($eventTypeId === null) {
            return ['passes' => []];
        }

        $passes = (new FestivalPassRepository())->findVisibleByEventTypeId($eventTypeId);

        foreach ($passes as $pass) {
            $pass->imageUrl = $this->assetPathMapper->resolveFestivalPassImagePath(
                $pass->imageUrl ?? '',
                $eventType
            );
        }

        return [
            'event' => (new EventService())->findById($eventId),
            'passes' => $passes,
        ];
    }

    // This builds the History location cards from the live History detail pages and sessions.
    private function buildHistoryLocations(): array
    {
        $historyPages = array_values(array_filter(
            $this->pageRepository->findAll(),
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

            $sections = $historyPage->id !== null ? $this->pageSectionRepository->findByPageId($historyPage->id) : [];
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
                'imageUrl' => $this->assetPathMapper->resolveHistoryMediaPath((string) ($detailHeroSection?->imageUrl ?? $event->hero_image ?? '')),
                'lat' => (float) ($locationPayload['lat'] ?? 0),
                'lng' => (float) ($locationPayload['lng'] ?? 0),
                'zoom' => (int) ($locationPayload['zoom'] ?? 17),
                'hasMap' => isset($locationPayload['lat'], $locationPayload['lng']),
            ];
        }

        return ['locations' => $items];
    }

    // This builds the History ticket cards and landing schedule rows from the live History sessions.
    private function buildHistoryTickets(): array
    {
        $events = (new EventService())->findByType('History');
        $eventIds = array_values(array_filter(array_map(
            static fn($event): ?int => $event->id,
            $events
        )));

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

    // This resolves the History event that owns the public landing schedule.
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

    // This maps one History session into the public History ticket schedule row.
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

    // This builds the public History ticket cards from the live History ticket prices.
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
                'priceLabel' => 'EUR ' . number_format((float) $ticketPrice->price, 2),
                'note' => $isFamily ? 'Up to 4 people' : 'Per person',
                'spotLabel' => $isFamily ? '4 spots per ticket' : '1 spot per ticket',
            ];
        }

        return array_values($cards);
    }

    // This builds the shared cart URL used by the public event landing and detail pages.
    private function eventCartHref(int $eventId): string
    {
        return $eventId > 0 ? '/cart?event=' . urlencode((string) $eventId) : '/cart';
    }

    // This finds the first page section of the requested type from one stored section list.
    private function findSectionByType(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    // This decodes one structured section payload into an array for shared content parsing.
    private function decodeSectionPayload(?string $content): array
    {
        $trimmed = trim((string) $content);

        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    // This builds the History venue subtitle shown on the shared History location cards.
    private function historySubtitle(string $description): string
    {
        $plain = trim(CmsTextSanitizer::toPlainText($description));

        if ($plain === '') {
            return '';
        }

        return mb_strlen($plain) > 90 ? mb_substr($plain, 0, 87) . '...' : $plain;
    }
}
