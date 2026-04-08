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
        return new self(new PageRepository(), new PageSectionRepository(), new CmsDetailPageDefaults());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private ICmsDetailPageDefaults $detailPageDefaults,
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
        $detailSectionTypes = $this->detailSectionTypes($page);

        if ($detailSectionTypes !== []) {
            return $detailSectionTypes;
        }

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
            'landing-jazz' => ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'landing-yummy' => ['hero_banner', 'about_section', 'how_it_works', 'restaurant_cards'],
            'landing-dance' => ['hero_banner', 'about_section', 'artists_section', 'program_section', 'festival_passes'],
            'landing-history' => ['history_hero_banner', 'history_about', 'history_explore', 'history_stroll', 'history_locations', 'history_tickets'],
            default => [],
        };
    }

    /**
     * @return string[]
     */
    // Loads detail-page section types from the shared default provider when the page owns code-based defaults. //
    private function detailSectionTypes(Page $page): array
    {
        if (!$this->detailPageDefaults->supports($page->pageDefinitionCode)) {
            return [];
        }

        return array_map(
            static fn(PageSection $section): string => $section->section_type,
            $this->detailPageDefaults->build($page->pageDefinitionCode),
        );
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
