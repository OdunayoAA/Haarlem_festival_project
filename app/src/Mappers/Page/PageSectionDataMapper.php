<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Public\Page\StorySchedulePageData;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Public\Artist\ArtistService;
use App\Services\Public\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Public\Page\DanceSectionDataService;
use App\Services\Public\Page\EventCardSectionDataService;
use App\Services\Public\Page\EventDetailSectionDataService;
use App\Services\Public\Page\EventMetadataSectionDataService;
use App\Services\Public\Page\HomeSectionDataService;
use App\Services\Public\Page\HistorySectionDataService;
use App\Services\Public\Page\IDanceSectionDataService;
use App\Services\Public\Page\IEventCardSectionDataService;
use App\Services\Public\Page\IEventDetailSectionDataService;
use App\Services\Public\Page\IEventMetadataSectionDataService;
use App\Services\Public\Page\IHistorySectionDataService;
use App\Services\Public\Page\IHomeSectionDataService;
use App\Services\Public\Page\IJazzSectionDataService;
use App\Services\Public\Page\IStorySectionDataService;
use App\Services\Public\Page\IYummySectionDataService;
use App\Services\Public\Page\JazzSectionDataService;
use App\Services\Public\Page\StorySectionDataService;
use App\Services\Public\Page\YummySectionDataService;
use App\Services\Session\SessionService;
use App\Services\Commerce\Ticket\TicketService;

final class PageSectionDataMapper
{
    public static function createDefault(): self
    {
        $eventService = EventService::createDefault();
        $artistService = ArtistService::createDefault();
        $imageService = new ImageService();
        $sessionService = SessionService::createDefault();
        $ticketService = TicketService::createDefault();
        $pageRepository = new PageRepository();
        $pageSectionRepository = new PageSectionRepository();
        $sessionRepository = new SessionRepository();
        $locationRepository = new LocationRepository();
        $hallRepository = new HallRepository();
        $festivalPassRepository = new FestivalPassRepository();
        $assetPathMapper = new PageAssetPathMapper();

        return new self(
            assetPathMapper: $assetPathMapper,
            jazzPreparedFieldsEnricher: new PageJazzPreparedFieldsEnricher($assetPathMapper),
            homeSectionDataService: new HomeSectionDataService(
                $eventService,
                $sessionRepository,
                $locationRepository,
                new PageHomeSectionMapper(),
            ),
            eventDetailSectionDataService: new EventDetailSectionDataService(
                $eventService,
                $imageService,
                $sessionService,
                $ticketService,
                new PageEventDetailSectionMapper($assetPathMapper),
            ),
            eventMetadataSectionDataService: new EventMetadataSectionDataService(
                $sessionRepository,
                $hallRepository,
                $locationRepository,
                $festivalPassRepository,
                $eventService,
                $artistService,
                $ticketService,
                new PageEventMetadataSectionMapper($assetPathMapper),
            ),
            yummySectionDataService: new YummySectionDataService(
                $eventService,
                $imageService,
                $sessionService,
                $ticketService,
                $locationRepository,
                new PageYummySectionMapper($assetPathMapper),
            ),
            jazzSectionDataService: new JazzSectionDataService(
                $eventService,
                $sessionService,
                $imageService,
                $artistService,
                $ticketService,
                new PageJazzSectionMapper($assetPathMapper),
            ),
            danceSectionDataService: new DanceSectionDataService(
                $artistService,
                $eventService,
                $sessionService,
                $locationRepository,
                new PageDanceSectionMapper($assetPathMapper),
            ),
            eventCardSectionDataService: new EventCardSectionDataService(
                $eventService,
                $sessionService,
                $imageService,
                $ticketService,
                new PageEventCardSectionMapper(),
            ),
            historySectionDataService: new HistorySectionDataService(
                $pageRepository,
                $pageSectionRepository,
                $assetPathMapper,
                $eventService,
                $sessionService,
                $ticketService,
                $locationRepository,
            ),
            storySectionDataService: self::createStorySectionDataService(
                $pageRepository,
                $sessionRepository,
                $locationRepository,
                $eventService,
                $ticketService,
                $imageService,
                $assetPathMapper,
            ),
        );
    }

    public function __construct(
        private PageAssetPathMapper $assetPathMapper,
        private PageJazzPreparedFieldsEnricher $jazzPreparedFieldsEnricher,
        private IHomeSectionDataService $homeSectionDataService,
        private IEventDetailSectionDataService $eventDetailSectionDataService,
        private IEventMetadataSectionDataService $eventMetadataSectionDataService,
        private IYummySectionDataService $yummySectionDataService,
        private IJazzSectionDataService $jazzSectionDataService,
        private IDanceSectionDataService $danceSectionDataService,
        private IEventCardSectionDataService $eventCardSectionDataService,
        private IHistorySectionDataService $historySectionDataService,
        private IStorySectionDataService $storySectionDataService,
    ) {}

    // Enriches one stored page section with its runtime view data. //
    public function map(Page $page, PageSection $section): PageSection
    {
        $sectionType = SectionType::tryFrom($section->sectionType);

        if ($sectionType === null) {
            return $section;
        }

        $section->imageUrl = $this->assetPathMapper->normalizeStoredImagePath((string) ($section->imageUrl ?? ''));
        $section->data = $this->resolveSectionData($page, $sectionType, $section);

        if (is_object($section->data)) {
            $section->enrichWithDataModel($section->data);
        }

        $this->applyPreparedFieldsForJazz($page, $sectionType, $section);

        return $section;
    }

    // Builds the Story schedule page data. //
    public function buildStorySchedulePageData(Page $page): StorySchedulePageData
    {
        return new StorySchedulePageData(
            page: $page,
            groups: $this->storySectionDataService->buildScheduleGroups(),
        );
    }

    // Resolves the runtime view data for one page section. //
    private function resolveSectionData(Page $page, SectionType $type, PageSection $section): mixed
    {
        if ($this->isHomePage($page)) {
            return $this->homeSectionDataService->build($type);
        }

        if ($this->shouldSkipEventDetailData($page, $type)) {
            return null;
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
            SectionType::HistoryDetailLocation => null,
            SectionType::Hero,
            SectionType::EventHero,
            SectionType::AboutUs,
            SectionType::Gallery,
            SectionType::SessionsTiming,
            SectionType::Pricing,
            SectionType::Reservation => $this->eventDetailSectionDataService->build($type, (int) $page->eventId),
            SectionType::EventMeta => $this->eventMetadataSectionDataService->buildEventMeta((int) $page->eventId),
            SectionType::EventDescription => $this->eventMetadataSectionDataService->buildEventDescription((int) $page->eventId),
            SectionType::FestivalPasses => $this->eventMetadataSectionDataService->buildFestivalPasses((int) $page->eventId, $page->eventType),
            SectionType::RestaurantCards => $this->yummySectionDataService->buildRestaurantCards(),
            SectionType::ArtistOverview => $this->jazzSectionDataService->buildArtistOverview($page->eventType),
            SectionType::ArtistsSection => $this->danceSectionDataService->buildArtists(),
            SectionType::AlbumsHighlights => $this->jazzSectionDataService->buildAlbumHighlights((int) $page->eventId),
            SectionType::ProgramSection => $this->danceSectionDataService->buildProgram(),
            SectionType::StoryCards => $this->storySectionDataService->buildLandingCards(),
            SectionType::StoryMediaSchedule => $this->storySectionDataService->buildDetailSectionData((int) $page->eventId),
            SectionType::DanceCard => $this->eventCardSectionDataService->build('Dance'),
            SectionType::HistoryCards => $this->eventCardSectionDataService->build('History'),
            SectionType::HistoryLocations => $this->historySectionDataService->buildLocations(),
            SectionType::HistoryTickets => $this->historySectionDataService->buildTickets($section),
            default => null,
        };
    }

    // Checks whether the current page is a Dance artist detail page. //
    private function isDanceArtistPage(Page $page): bool
    {
        return trim((string) $page->pageDefinitionCode) === 'detail-dance-artist';
    }

    // Checks whether the current page is the shared homepage. //
    private function isHomePage(Page $page): bool
    {
        return strtolower(trim((string) $page->slug)) === 'home';
    }

    // Blocks event-detail runtime data on Dance artist pages. //
    private function shouldSkipEventDetailData(Page $page, SectionType $type): bool
    {
        return $this->isDanceArtistPage($page) && $this->usesEventDetailData($type);
    }

    // Checks whether the section uses event-detail data. //
    private function usesEventDetailData(SectionType $type): bool
    {
        return in_array($type, [
            SectionType::Hero,
            SectionType::EventHero,
            SectionType::AboutUs,
            SectionType::Gallery,
            SectionType::SessionsTiming,
            SectionType::Pricing,
            SectionType::Reservation,
            SectionType::EventMeta,
            SectionType::EventDescription,
            SectionType::AlbumsHighlights,
        ], true);
    }

    // Loads the Story section data service. //
    private static function createStorySectionDataService(
        PageRepository $pageRepository,
        SessionRepository $sessionRepository,
        LocationRepository $locationRepository,
        EventService $eventService,
        TicketService $ticketService,
        ImageService $imageService,
        PageAssetPathMapper $assetPathMapper,
    ): IStorySectionDataService {
        $presentationMapper = new PageStoryPresentationMapper($assetPathMapper);

        return new StorySectionDataService(
            $pageRepository,
            $sessionRepository,
            $locationRepository,
            $eventService,
            $ticketService,
            $imageService,
            $assetPathMapper,
            new PageStoryLandingSectionMapper($presentationMapper),
            new PageStoryScheduleSectionMapper($presentationMapper),
        );
    }

    // Prepares section-level fields so templates stay presentation-focused. //
    private function applyPreparedFieldsForJazz(Page $page, SectionType $type, PageSection $section): void
    {
        if (!$this->isJazzPage($page)) {
            return;
        }

        $this->jazzPreparedFieldsEnricher->apply($page, $type, $section);
    }

    // Checks whether the current page belongs to the Jazz public flow. //
    private function isJazzPage(Page $page): bool
    {
        return trim((string) $page->eventType) === 'Jazz'
            || str_contains(trim((string) $page->pageDefinitionCode), 'jazz');
    }
}
