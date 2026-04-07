<?php

namespace App\Services\Cms\Artist;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Models\Artist;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;

final class ArtistDetailPageService implements IArtistDetailPageService
{
    private const PAGE_DEFINITION_CODE = 'detail-dance-artist';
    private const ALLOWED_SECTION_TYPES = [
        'artist_hero',
        'artist_tracks',
        'artist_career',
        'artist_schedule',
        'artist_gallery',
        'artist_platforms',
    ];

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Loads the linked public detail page for one artist. //
    public function findDetailPage(Artist $artist): ?Page
    {
        $slug = trim((string) ($artist->slug ?? ''));

        return $slug === '' ? null : $this->pageRepository->findDanceArtistDetailBySlug($slug);
    }

    // Saves the linked public detail page for one artist. //
    public function saveDetailPage(Artist $artist, int $createdBy, ?string $previousSlug = null): Page
    {
        $pageDefinitionId = $this->requirePageDefinitionId();
        $page = $this->findExistingPage($artist, $previousSlug);

        if ($page === null) {
            return $this->createDetailPage($artist, $createdBy, $pageDefinitionId);
        }

        return $this->updateDetailPage($page, $artist, $createdBy, $pageDefinitionId);
    }

    // Deletes the linked public detail page and its sections. //
    public function deleteDetailPage(Artist $artist): void
    {
        $page = $this->findDetailPage($artist);

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Finds the existing public detail page for the current or previous slug. //
    private function findExistingPage(Artist $artist, ?string $previousSlug): ?Page
    {
        $oldSlug = trim((string) $previousSlug);

        if ($oldSlug !== '') {
            $page = $this->pageRepository->findDanceArtistDetailBySlug($oldSlug);

            if ($page !== null) {
                return $page;
            }
        }

        return $this->findDetailPage($artist);
    }

    // Creates one new public detail page and its template sections. //
    private function createDetailPage(Artist $artist, int $createdBy, int $pageDefinitionId): Page
    {
        $pageId = $this->pageRepository->create($this->newDetailPage($artist, $createdBy, $pageDefinitionId));

        foreach ($this->templateSections($pageDefinitionId) as $index => $templateSection) {
            $this->pageSectionRepository->create($this->clonedSection($pageId, $templateSection, $index));
        }

        return $this->requirePageById($pageId);
    }

    // Updates one existing public detail page and repairs its section set. //
    private function updateDetailPage(Page $page, Artist $artist, int $createdBy, int $pageDefinitionId): Page
    {
        $this->pageRepository->update($this->updatedDetailPage($page, $artist, $createdBy, $pageDefinitionId));

        if ($page->id !== null) {
            $this->repairSections($page->id, $pageDefinitionId);
        }

        return $this->requirePageById((int) $page->id);
    }

    // Builds one new detail page model for the selected artist. //
    private function newDetailPage(Artist $artist, int $createdBy, int $pageDefinitionId): Page
    {
        return new Page(
            id: null,
            page_definition_id: $pageDefinitionId,
            event_id: null,
            event_type_id: EventType::Dance->id(),
            title: $artist->name,
            slug: $artist->slug,
            created_by: $createdBy,
        );
    }

    // Builds one updated detail page model for the selected artist. //
    private function updatedDetailPage(Page $page, Artist $artist, int $createdBy, int $pageDefinitionId): Page
    {
        return new Page(
            id: $page->id,
            page_definition_id: $pageDefinitionId,
            event_id: null,
            event_type_id: EventType::Dance->id(),
            title: $artist->name,
            slug: $artist->slug,
            created_by: $page->created_by > 0 ? $page->created_by : $createdBy,
            event_type: $page->eventType,
            page_definition_code: self::PAGE_DEFINITION_CODE,
            sections: $page->sections,
        );
    }

    // Repairs one artist page so it only contains the allowed template sections. //
    private function repairSections(int $pageId, int $pageDefinitionId): void
    {
        $existingTypes = $this->removeInvalidSections($pageId);

        foreach ($this->templateSections($pageDefinitionId) as $index => $templateSection) {
            if (in_array($templateSection->section_type, $existingTypes, true)) {
                continue;
            }

            $this->pageSectionRepository->create($this->clonedSection($pageId, $templateSection, $index));
        }
    }

    /**
     * @return string[]
     */
    // Removes invalid sections and returns the remaining section types. //
    private function removeInvalidSections(int $pageId): array
    {
        $existingTypes = [];

        foreach ($this->pageSectionRepository->findByPageId($pageId) as $section) {
            if (!in_array($section->section_type, self::ALLOWED_SECTION_TYPES, true)) {
                if ($section->id !== null) {
                    $this->pageSectionRepository->delete($section->id);
                }

                continue;
            }

            $existingTypes[] = $section->section_type;
        }

        return $existingTypes;
    }

    /**
     * @return PageSection[]
     */
    // Loads the allowed template sections from the live artist page template. //
    private function templateSections(int $pageDefinitionId): array
    {
        $templatePage = $this->pageRepository->findTemplatePageByDefinitionId($pageDefinitionId);

        if ($templatePage?->id === null) {
            throw new ConflictException('The Dance artist page template is missing in the CMS.');
        }

        $sections = array_values(array_filter(
            $this->pageSectionRepository->findByPageId($templatePage->id),
            fn(PageSection $section): bool => in_array($section->section_type, self::ALLOWED_SECTION_TYPES, true),
        ));

        if ($sections === []) {
            throw new ConflictException('The Dance artist page template has no editable sections.');
        }

        return $sections;
    }

    // Builds one cloned section row for the selected artist detail page. //
    private function clonedSection(int $pageId, PageSection $templateSection, int $index): PageSection
    {
        return new PageSection(
            id: null,
            page_id: $pageId,
            section_type: $templateSection->section_type,
            title: $templateSection->title,
            content: null,
            image_url: null,
            sort_order: $templateSection->sort_order > 0 ? $templateSection->sort_order : $index + 1,
            is_visible: $templateSection->is_visible,
            button_text: $templateSection->button_text,
            button_url: $templateSection->button_url,
            subtitle: $templateSection->subtitle,
            label_text: $templateSection->label_text,
            data: [],
        );
    }

    // Resolves the page-definition id used by all artist detail pages. //
    private function requirePageDefinitionId(): int
    {
        $pageDefinitionId = $this->pageRepository->findPageDefinitionIdByCode(self::PAGE_DEFINITION_CODE);

        if ($pageDefinitionId !== null) {
            return $pageDefinitionId;
        }

        throw new ConflictException('The Dance artist page template is missing in the CMS.');
    }

    // Loads one stored page by id or throws the CMS message. //
    private function requirePageById(int $pageId): Page
    {
        $page = $this->pageRepository->findById($pageId);

        if ($page !== null) {
            return $page;
        }

        throw new NotFoundException('The linked Dance artist page could not be loaded.');
    }
}
use App\Exceptions\NotFoundException;
