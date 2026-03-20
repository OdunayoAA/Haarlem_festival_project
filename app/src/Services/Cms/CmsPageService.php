<?php

namespace App\Services\Cms;

use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use RuntimeException;
use Throwable;

final class CmsPageService implements ICmsPageService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
    ) {
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
    }

    // Loads every CMS page with its sections for the admin page library.
    public function getPages(): array
    {
        try {
            $pages = $this->pageRepository->findAll();
            $pageIds = array_values(array_filter(
                array_map(static fn(Page $page): ?int => $page->id, $pages),
                static fn(?int $id): bool => $id !== null
            ));

            $sectionsByPageId = $this->pageSectionRepository->findByPageIdsGrouped($pageIds);

            foreach ($pages as $page) {
                $page->sections = $page->id !== null
                    ? ($sectionsByPageId[$page->id] ?? [])
                    : [];
            }

            return $pages;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS pages.', 0, $throwable);
        }
    }

    // Loads one CMS page together with its sections for the edit flow.
    public function getPageById(int $id): ?Page
    {
        try {
            $page = $this->pageRepository->findById($id);

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->pageSectionRepository->findByPageId($page->id);
            }

            return $page;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS page.', 0, $throwable);
        }
    }

    // Loads every section for one CMS page.
    public function getSectionsForPage(int $pageId): array
    {
        try {
            return $this->pageSectionRepository->findByPageId($pageId);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load page sections.', 0, $throwable);
        }
    }

    /**
     * @return string[]
     */
    // Loads the section-type choices that belong to one shared CMS page context.
    public function getSectionTypeOptionsForPage(Page $page): array
    {
        try {
            $contextTypes = $this->pageSectionRepository->findSectionTypesForContext(
                eventTypeId: $page->eventTypeId,
                isDetailPage: $page->eventId !== null,
                isFixedPage: $page->eventId === null && $page->eventTypeId === null,
                slug: $page->slug,
            );

            if ($contextTypes === [] && $page->eventTypeId !== null && $page->eventId !== null) {
                $contextTypes = $this->pageSectionRepository->findDefaultSectionTypesForEventTypeId($page->eventTypeId);
            }

            $existingTypes = array_map(
                static fn(PageSection $section): string => $section->section_type,
                $page->sections
            );

            return $this->uniqueSectionTypes([
                ...$contextTypes,
                ...$existingTypes,
                ...$this->defaultSectionTypesForPage($page),
            ]);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load section type options.', 0, $throwable);
        }
    }

    // Loads one CMS page section by id.
    public function getSectionById(int $id): ?PageSection
    {
        try {
            return $this->pageSectionRepository->findById($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load page section.', 0, $throwable);
        }
    }

    // Creates one shared page section.
    public function createSection(PageSection $section): int
    {
        try {
            return $this->pageSectionRepository->create($section);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to create page section.', 0, $throwable);
        }
    }

    // Updates one shared page section.
    public function updateSection(PageSection $section): bool
    {
        try {
            return $this->pageSectionRepository->update($section);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to update page section.', 0, $throwable);
        }
    }

    // Deletes one shared page section.
    public function deleteSection(int $id): bool
    {
        try {
            return $this->pageSectionRepository->delete($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to delete page section.', 0, $throwable);
        }
    }

    // Deletes one shared CMS page row.
    public function deletePage(int $id): bool
    {
        try {
            return $this->pageRepository->delete($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to delete page.', 0, $throwable);
        }
    }

    /**
     * @return string[]
     */
    // Provides the fallback section types when the live DB context is still sparse.
    private function defaultSectionTypesForPage(Page $page): array
    {
        $slug = strtolower(trim((string) ($page->slug ?? '')));
        $eventType = strtolower(trim((string) $page->eventType));
        $hasEvent = $page->eventId !== null;

        if ($slug === 'home' || ($slug === '' && !$hasEvent && $eventType === '')) {
            return [
                'hero_banner',
                'about_section',
                'jazz_card',
                'yummy_card',
                'dance_card',
                'stories_card',
                'history_card',
            ];
        }

        return match ($eventType) {
            'stories' => $hasEvent
                ? ['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery']
                : ['hero_banner', 'about_section', 'story_info', 'story_cards'],
            'jazz' => $hasEvent
                ? ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery']
                : ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'yummy' => $hasEvent
                ? ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery']
                : ['hero_banner', 'about_section', 'how_it_works', 'restaurant_cards'],
            'dance' => $hasEvent
                ? ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery']
                : ['hero_banner', 'about_section', 'artists_section'],
            'history' => $hasEvent
                ? ['event_hero', 'event_meta', 'event_description', 'gallery']
                : ['hero_banner', 'about_section'],
            default => [],
        };
    }

    /**
     * @param string[] $sectionTypes
     * @return string[]
     */
    // Removes duplicates and empty entries while keeping the first meaningful order.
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
