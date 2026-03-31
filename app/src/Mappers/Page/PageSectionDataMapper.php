<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Page\StorySchedulePageData;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class PageSectionDataMapper
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?PageAssetPathMapper $assetPathMapper = null,
        private ?PageHomeSectionMapper $homeSectionMapper = null,
        private ?PageEventDetailSectionMapper $eventDetailSectionMapper = null,
        private ?PageEventMetadataSectionMapper $eventMetadataSectionMapper = null,
        private ?PageYummySectionMapper $yummySectionMapper = null,
        private ?PageJazzSectionMapper $jazzSectionMapper = null,
        private ?PageDanceSectionMapper $danceSectionMapper = null,
        private ?PageEventCardSectionMapper $eventCardSectionMapper = null,
        private ?PageHistorySectionMapper $historySectionMapper = null,
        private ?PageEventSectionMapper $eventSectionMapper = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
        $this->homeSectionMapper = $homeSectionMapper ?? new PageHomeSectionMapper();
        $this->eventDetailSectionMapper = $eventDetailSectionMapper ?? new PageEventDetailSectionMapper($this->assetPathMapper);
        $this->eventMetadataSectionMapper = $eventMetadataSectionMapper ?? new PageEventMetadataSectionMapper($this->assetPathMapper);
        $this->yummySectionMapper = $yummySectionMapper ?? new PageYummySectionMapper($this->assetPathMapper);
        $this->jazzSectionMapper = $jazzSectionMapper ?? new PageJazzSectionMapper($this->assetPathMapper);
        $this->danceSectionMapper = $danceSectionMapper ?? new PageDanceSectionMapper($this->assetPathMapper);
        $this->eventCardSectionMapper = $eventCardSectionMapper ?? new PageEventCardSectionMapper();
        $this->historySectionMapper = $historySectionMapper ?? new PageHistorySectionMapper(
            pageRepository: $this->pageRepository,
            pageSectionRepository: $this->pageSectionRepository,
            assetPathMapper: $this->assetPathMapper,
        );
        $this->eventSectionMapper = $eventSectionMapper ?? new PageEventSectionMapper();
    }

    // This enriches one shared DB page section and uses the focused mapper classes for runtime data.
    public function map(Page $page, PageSection $section): PageSection
    {
        $sectionType = SectionType::tryFrom($section->sectionType);

        if ($sectionType === null) {
            return $section;
        }

        $section->imageUrl = $this->assetPathMapper->normalizeStoredImagePath((string) ($section->imageUrl ?? ''));
        $section->data = $this->resolveSectionData($page, $sectionType);

        if (is_object($section->data)) {
            $section->enrichWithDataModel($section->data);
        }

        return $section;
    }

    // This builds the Story schedule page data and uses PageEventSectionMapper for the grouped Story schedule rows.
    public function buildStorySchedulePageData(Page $page): StorySchedulePageData
    {
        return new StorySchedulePageData(
            page: $page,
            groups: $this->eventSectionMapper->buildScheduleGroups(),
        );
    }

    // This resolves the runtime section data for one public page section by delegating to the focused mapper classes.
    private function resolveSectionData(Page $page, SectionType $type): mixed
    {
        if (strtolower(trim((string) $page->slug)) === 'home') {
            return $this->homeSectionMapper->map($type);
        }

        if ($this->isDanceArtistPage($page) && $this->usesEventDetailData($type)) {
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
            SectionType::Reservation => $this->eventDetailSectionMapper->map($type, (int) $page->eventId, $page->eventType),
            SectionType::EventMeta => $this->eventMetadataSectionMapper->buildEventMeta((int) $page->eventId),
            SectionType::EventDescription => $this->eventMetadataSectionMapper->buildEventDescription((int) $page->eventId),
            SectionType::FestivalPasses => $this->eventMetadataSectionMapper->buildFestivalPasses((int) $page->eventId, $page->eventType),
            SectionType::RestaurantCards => $this->yummySectionMapper->buildRestaurantCards(),
            SectionType::ArtistOverview => $this->jazzSectionMapper->buildArtistOverview($page->eventType),
            SectionType::ArtistsSection => $this->danceSectionMapper->buildArtists(),
            SectionType::AlbumsHighlights => $this->jazzSectionMapper->buildAlbumHighlights((int) $page->eventId),
            SectionType::ProgramSection => $this->danceSectionMapper->buildProgram(),
            SectionType::StoryCards => $this->eventSectionMapper->buildLandingCards(),
            SectionType::StoryMediaSchedule => $this->eventSectionMapper->buildDetailSectionData((int) $page->eventId),
            SectionType::DanceCard => $this->eventCardSectionMapper->build('Dance'),
            SectionType::HistoryCards => $this->eventCardSectionMapper->build('History'),
            SectionType::HistoryLocations => $this->historySectionMapper->buildLocations(),
            SectionType::HistoryTickets => $this->historySectionMapper->buildTickets(),
            default => null,
        };
    }

    // This method checks whether the current page is a Dance artist detail page.
    private function isDanceArtistPage(Page $page): bool
    {
        return trim((string) $page->pageDefinitionCode) === 'detail-dance-artist';
    }

    // This method blocks event-detail section mappers from running on Dance artist detail pages.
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
}
