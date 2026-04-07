<?php

namespace App\Services\Cms\Page;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class CmsPageService implements ICmsPageService
{
    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Loads every CMS page with its sections for the admin page library. //
    public function getPages(): array
    {
        $pages = array_values(array_filter(
            $this->pageRepository->findAll(),
            static fn(Page $page): bool => $page->pageDefinitionId !== null && $page->pageDefinitionCode !== '',
        ));
        $pageIds = array_values(array_filter(
            array_map(static fn(Page $page): ?int => $page->id, $pages),
            static fn(?int $id): bool => $id !== null,
        ));
        $sectionsByPageId = $this->pageSectionRepository->findByPageIdsGrouped($pageIds);

        foreach ($pages as $page) {
            $page->sections = $page->id !== null ? ($sectionsByPageId[$page->id] ?? []) : [];
        }

        return $pages;
    }

    // Loads one CMS page together with its sections for the edit flow. //
    public function getPageById(int $id): ?Page
    {
        $page = $this->pageRepository->findById($id);

        if ($page !== null && $page->id !== null) {
            $page->sections = $this->pageSectionRepository->findByPageId($page->id);
        }

        return $page;
    }

    // Loads one homepage or landing page and blocks event detail pages from this CMS flow. //
    public function requireStandalonePage(int $id): Page
    {
        $page = $this->getPageById($id);

        if ($page === null) {
            throw new NotFoundException('The selected page could not be found.');
        }

        if ($page->event_id !== null) {
            throw new ConflictException('Event detail pages are managed through the shared event CMS.');
        }

        return $page;
    }

    /**
     * @return PageSection[]
     */
    // Loads every section for one CMS page. //
    public function getSectionsForPage(int $pageId): array
    {
        return $this->pageSectionRepository->findByPageId($pageId);
    }

    /**
     * @return string[]
     */
    // Loads the section-type choices that belong to one shared CMS page context. //
    public function getSectionTypeOptionsForPage(Page $page): array
    {
        $contextTypes = $this->pageSectionRepository->findSectionTypesForContext(
            eventTypeId: $page->eventTypeId,
            isDetailPage: str_starts_with($page->pageDefinitionCode, 'detail-'),
            isFixedPage: $page->pageDefinitionCode === 'fixed-home',
            slug: $page->slug,
        );

        if ($contextTypes === [] && $page->pageDefinitionId !== null) {
            $contextTypes = $this->pageSectionRepository->findSectionTypesForPageDefinitionId($page->pageDefinitionId);
        }

        $existingTypes = array_map(
            static fn(PageSection $section): string => $section->section_type,
            $page->sections,
        );

        return $this->uniqueSectionTypes([
            ...$contextTypes,
            ...$existingTypes,
            ...$this->defaultSectionTypesForPage($page),
        ]);
    }

    // Loads one CMS page section by id. //
    public function getSectionById(int $id): ?PageSection
    {
        return $this->pageSectionRepository->findById($id);
    }

    // Creates one shared page section. //
    public function createSection(PageSection $section): int
    {
        return $this->pageSectionRepository->create($section);
    }

    // Updates one shared page section. //
    public function updateSection(PageSection $section): bool
    {
        return $this->pageSectionRepository->update($section);
    }

    // Deletes one shared page section. //
    public function deleteSection(int $id): bool
    {
        return $this->pageSectionRepository->delete($id);
    }

    // Deletes one standalone CMS page row after enforcing the shared page rules. //
    public function deleteStandalonePage(int $id): bool
    {
        $page = $this->requireStandalonePage($id);

        if ($page->pageDefinitionCode === 'fixed-home') {
            throw new ConflictException('The homepage is fixed and can only be edited.');
        }

        return $this->pageRepository->delete($id);
    }

    // Defines the clean homepage section ownership used by the shared CMS. //
    private function defaultSectionTypesForPage(Page $page): array
    {
        return match ($page->pageDefinitionCode) {
            'fixed-home' => [
                'hero_banner',
                'about_section',
                'explore',
                'explore_tile_a',
                'explore_tile_b',
                'explore_tile_c',
                'explore_tile_d',
                'history_card',
                'stories_card',
                'jazz_card',
                'dance_card',
                'yummy_card',
                'locations',
            ],
            'landing-stories' => ['hero_banner', 'about_section', 'story_info', 'story_cards'],
            'detail-stories-event' => ['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery'],
            'landing-jazz' => ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'detail-jazz-event' => ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery'],
            'landing-yummy' => ['hero_banner', 'about_section', 'how_it_works', 'restaurant_cards'],
            'detail-yummy-event' => ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery', 'reservation'],
            'landing-dance' => ['hero_banner', 'about_section', 'artists_section', 'program_section', 'festival_passes'],
            'detail-dance-artist' => ['artist_hero', 'artist_tracks', 'artist_career', 'artist_schedule', 'artist_gallery', 'artist_platforms'],
            'landing-history' => ['history_hero_banner', 'history_about', 'history_explore', 'history_stroll', 'history_locations', 'history_tickets'],
            'detail-history-event' => ['history_detail_hero', 'history_detail_explore', 'history_detail_significance', 'history_detail_relevance', 'history_detail_location'],
            default => [],
        };
    }

    // Removes duplicates while keeping the first meaningful order. //
    private function uniqueSectionTypes(array $sectionTypes): array
    {
        $unique = [];

        foreach ($sectionTypes as $sectionType) {
            $trimmed = trim((string) $sectionType);

            if ($trimmed === '' || in_array($trimmed, $unique, true)) {
                continue;
            }

            $unique[] = $trimmed;
        }

        return $unique;
    }
}
