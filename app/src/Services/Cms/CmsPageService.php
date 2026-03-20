<?php

namespace App\Services\Cms;

use App\Enum\CmsPageType;
use App\Models\Cms\CmsPageDefinition;
use App\Models\Cms\CmsPageFormErrors;
use App\Models\Cms\CmsPageFormInput;
use App\Models\Cms\CmsPageFormOptions;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\CmsPageDefinition\CmsPageDefinitionRepository;
use App\Repositories\CmsPageDefinition\ICmsPageDefinitionRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use RuntimeException;
use Throwable;

final class CmsPageService implements ICmsPageService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?ICmsPageDefinitionRepository $pageDefinitionRepository = null,
        private ?IEventService $eventService = null,
    ) {
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
        $this->pageDefinitionRepository = $this->pageDefinitionRepository ?? new CmsPageDefinitionRepository();
        $this->eventService = $this->eventService ?? new EventService();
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

    // Loads the typed page form options from the shared DB tables.
    public function getPageFormOptions(): CmsPageFormOptions
    {
        try {
            return new CmsPageFormOptions(
                pageDefinitions: $this->pageDefinitionRepository->findActive(),
                events: $this->eventService->findAll(),
            );
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load page form options.', 0, $throwable);
        }
    }

    // Resolves the typed page form input for an existing page.
    public function buildPageFormInputFromPage(Page $page): CmsPageFormInput
    {
        $definitionId = $page->page_definition_id;

        if ($definitionId === null && $page->event_id === null) {
            foreach ($this->pageDefinitionRepository->findActive() as $definition) {
                if ($this->matchesDefinition($page, $definition)) {
                    $definitionId = $definition->id;
                    break;
                }
            }
        }

        return CmsPageFormInput::fromPage($page, $definitionId);
    }

    // Validates one typed page form input against the shared CMS rules.
    public function validatePageFormInput(CmsPageFormInput $input, ?int $pageId = null): CmsPageFormErrors
    {
        return match ($input->pageType) {
            CmsPageType::Fixed => $this->validateDefinitionPageInput($input, CmsPageType::Fixed, $pageId),
            CmsPageType::Landing => $this->validateDefinitionPageInput($input, CmsPageType::Landing, $pageId),
            CmsPageType::EventDetail => $this->validateEventDetailPageInput($input, $pageId),
            CmsPageType::All => new CmsPageFormErrors(pageType: 'Please choose a valid page type.'),
        };
    }

    // Creates one shared page from the typed page form input.
    public function createPageFromInput(CmsPageFormInput $input, int $createdBy): int
    {
        $page = $this->buildPageFromInput($input, $createdBy);
        return $this->createPage($page);
    }

    // Updates one shared page from the typed page form input.
    public function updatePageFromInput(int $pageId, CmsPageFormInput $input): bool
    {
        $existingPage = $this->getPageById($pageId);

        if ($existingPage === null) {
            throw new RuntimeException('Page not found.');
        }

        $page = $this->buildPageFromInput($input, $existingPage->created_by, $existingPage);
        return $this->updatePage($page);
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

    // Creates one shared CMS page row.
    public function createPage(Page $page): int
    {
        try {
            return $this->pageRepository->create($page);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to create page.', 0, $throwable);
        }
    }

    // Updates one shared CMS page row.
    public function updatePage(Page $page): bool
    {
        try {
            return $this->pageRepository->update($page);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to update page.', 0, $throwable);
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

    // Validates the fixed and landing page paths against shared DB definitions.
    private function validateDefinitionPageInput(CmsPageFormInput $input, CmsPageType $expectedType, ?int $pageId): CmsPageFormErrors
    {
        $definition = $this->findDefinition($input->pageDefinitionId);

        if ($definition === null) {
            return new CmsPageFormErrors(pageDefinitionId: 'Please choose a page from the shared CMS list.');
        }

        if ($definition->pageType !== $expectedType->value) {
            return new CmsPageFormErrors(form: 'The selected page does not match the chosen page type.');
        }

        $existingPage = $this->pageRepository->findByPageDefinitionId((int) $definition->id);
        if ($existingPage !== null && $existingPage->id !== $pageId) {
            return new CmsPageFormErrors(pageDefinitionId: 'This page already exists. Open it from the page library instead of creating it again.');
        }

        if ($expectedType === CmsPageType::Landing && $definition->eventTypeId === null) {
            return new CmsPageFormErrors(form: 'The selected landing page is missing its event type definition.');
        }

        return CmsPageFormErrors::empty();
    }

    // Validates the event-detail path where the linked event is the source of truth.
    private function validateEventDetailPageInput(CmsPageFormInput $input, ?int $pageId): CmsPageFormErrors
    {
        if ($input->eventId === null) {
            return new CmsPageFormErrors(eventId: 'Please choose the event for this detail page.');
        }

        $event = $this->eventService->findById($input->eventId);

        if ($event === null) {
            return new CmsPageFormErrors(eventId: 'The selected event could not be found.');
        }

        $existingDetailPage = $this->pageRepository->findByEventId($event->id ?? 0);
        if ($existingDetailPage !== null && $existingDetailPage->id !== $pageId) {
            return new CmsPageFormErrors(eventId: 'This event already has a detail page. Open it from the page library instead of creating it again.');
        }

        $existingSlugPage = $this->pageRepository->findBySlug($event->slug);
        if ($existingSlugPage !== null && $existingSlugPage->id !== $pageId && $existingSlugPage->event_id !== $event->id) {
            return new CmsPageFormErrors(eventId: 'The event slug is already used by another page.');
        }

        return CmsPageFormErrors::empty();
    }

    // Builds the stored page model from the typed page form input.
    private function buildPageFromInput(CmsPageFormInput $input, int $createdBy, ?Page $existingPage = null): Page
    {
        $pageId = $existingPage?->id;
        $errors = $this->validatePageFormInput($input, $pageId);

        if ($errors->hasAny()) {
            throw new RuntimeException($errors->firstMessage());
        }

        return match ($input->pageType) {
            CmsPageType::Fixed => $this->buildDefinitionPage($input, $createdBy, $pageId),
            CmsPageType::Landing => $this->buildDefinitionPage($input, $createdBy, $pageId),
            CmsPageType::EventDetail => $this->buildEventDetailPage($input, $createdBy, $pageId),
            CmsPageType::All => throw new RuntimeException('Please choose a valid page type.'),
        };
    }

    // Builds the stored page model for fixed and landing pages from shared definitions.
    private function buildDefinitionPage(CmsPageFormInput $input, int $createdBy, ?int $pageId): Page
    {
        $definition = $this->requireDefinition($input->pageDefinitionId);

        return new Page(
            id: $pageId,
            page_definition_id: $definition->id,
            event_id: null,
            event_type_id: $definition->eventTypeId,
            title: $definition->title,
            slug: $definition->slug,
            created_by: $createdBy,
        );
    }

    // Builds the stored page model for an event detail page.
    private function buildEventDetailPage(CmsPageFormInput $input, int $createdBy, ?int $pageId): Page
    {
        $event = $this->eventService->findById((int) $input->eventId);

        if ($event === null) {
            throw new RuntimeException('The selected event could not be found.');
        }

        return new Page(
            id: $pageId,
            page_definition_id: null,
            event_id: $event->id,
            event_type_id: $event->event_type_id,
            title: $event->title,
            slug: $event->slug,
            created_by: $createdBy,
        );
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
                'hero',
                'stats',
                'about',
                'explore',
                'explore_tile_a',
                'explore_tile_b',
                'explore_tile_c',
                'explore_tile_d',
                'history',
                'stories',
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
                ? ['hero', 'about_us', 'gallery']
                : ['hero_banner', 'about_section', 'how_it_works', 'story_cards'],
            'jazz' => $hasEvent
                ? ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery']
                : ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'yummy' => $hasEvent
                ? ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery']
                : ['hero_banner', 'about_section', 'how_it_works', 'restaurant_cards'],
            'dance' => $hasEvent
                ? ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery']
                : ['hero_banner', 'about_section', 'artists_section', 'program_section', 'passes_section'],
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

    // Loads one CMS page definition by id when it is optional for rendering.
    private function findDefinition(?int $definitionId): ?CmsPageDefinition
    {
        if ($definitionId === null) {
            return null;
        }

        return $this->pageDefinitionRepository->findById($definitionId);
    }

    // Loads one CMS page definition by id when it is required for saving.
    private function requireDefinition(?int $definitionId): CmsPageDefinition
    {
        $definition = $this->findDefinition($definitionId);

        if ($definition === null) {
            throw new RuntimeException('The selected page definition could not be found.');
        }

        return $definition;
    }

    // Matches one stored page row to its shared page definition.
    private function matchesDefinition(Page $page, CmsPageDefinition $definition): bool
    {
        if (($page->slug ?? '') !== $definition->slug) {
            return false;
        }

        if ($page->event_id !== null) {
            return false;
        }

        return match ($definition->pageType) {
            CmsPageType::Fixed->value => $page->event_type_id === null,
            CmsPageType::Landing->value => $page->event_type_id === $definition->eventTypeId,
            default => false,
        };
    }
}
