<?php

namespace App\Mappers\CmsMapper;

use App\Enum\EventType;
use App\Exceptions\CmsPageException;
use App\Models\Artist;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;

final class CmsArtistPageMapper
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

    // Ensures the linked Dance artist detail page exists and stays in sync with the artist record.
    public function ensureDetailPageForArtist(Artist $artist, int $createdBy): void
    {
        $pageDefinitionId = $this->requirePageDefinitionId();
        $page = $this->pageRepository->findBySlug((string) ($artist->slug ?? ''));

        if ($page === null) {
            $pageId = $this->pageRepository->create(new Page(
                id: null,
                page_definition_id: $pageDefinitionId,
                event_id: null,
                event_type_id: EventType::Dance->id(),
                title: $artist->name,
                slug: $artist->slug,
                created_by: $createdBy,
            ));

            $this->seedDefaultSections($pageId, $pageDefinitionId);
            return;
        }

        $this->pageRepository->update(new Page(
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
        ));

        if ($page->id !== null) {
            $this->repairDetailPageSections($page->id, $pageDefinitionId);
        }
    }

    // Deletes the linked Dance artist page and its sections when the artist is removed.
    public function deleteDetailPageForArtist(Artist $artist): void
    {
        $page = $this->pageRepository->findBySlug((string) ($artist->slug ?? ''));

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Resolves the persisted page-definition id used by all Dance artist detail pages.
    private function requirePageDefinitionId(): int
    {
        $pageDefinitionId = $this->pageRepository->findPageDefinitionIdByCode(self::PAGE_DEFINITION_CODE);

        if ($pageDefinitionId === null) {
            throw new CmsPageException('The Dance artist page template is missing in the CMS.');
        }

        return $pageDefinitionId;
    }

    // Seeds a new Dance artist page with the real current section template from the live DB.
    private function seedDefaultSections(int $pageId, int $pageDefinitionId): void
    {
        foreach ($this->buildSeedSections($pageDefinitionId) as $index => $templateSection) {
            $this->pageSectionRepository->create(new PageSection(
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
            ));
        }
    }

    // This method removes invalid artist-page sections and restores any missing required sections.
    private function repairDetailPageSections(int $pageId, int $pageDefinitionId): void
    {
        $sections = $this->pageSectionRepository->findByPageId($pageId);
        $existingTypes = [];

        foreach ($sections as $section) {
            if (!in_array($section->section_type, self::ALLOWED_SECTION_TYPES, true)) {
                if ($section->id !== null) {
                    $this->pageSectionRepository->delete($section->id);
                }
                continue;
            }

            $existingTypes[] = $section->section_type;
        }

        if ($this->hasAllAllowedSectionTypes($existingTypes)) {
            return;
        }

        foreach ($this->buildSeedSections($pageDefinitionId) as $index => $templateSection) {
            if (in_array($templateSection->section_type, $existingTypes, true)) {
                continue;
            }

            $this->pageSectionRepository->create(new PageSection(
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
            ));
        }
    }

    /**
     * @return PageSection[]
     */
    // This method builds the allowed Dance artist template sections from the live template when possible.
    private function buildSeedSections(int $pageDefinitionId): array
    {
        $templatePage = $this->pageRepository->findTemplatePageByDefinitionId($pageDefinitionId);

        if ($templatePage?->id !== null) {
            $templateSections = array_values(array_filter(
                $this->pageSectionRepository->findByPageId($templatePage->id),
                fn(PageSection $section): bool => in_array($section->section_type, self::ALLOWED_SECTION_TYPES, true),
            ));

            if ($templateSections !== []) {
                return $templateSections;
            }
        }

        return array_map(
            fn(string $sectionType, int $index): PageSection => new PageSection(
                id: null,
                page_id: 0,
                section_type: $sectionType,
                title: null,
                content: null,
                image_url: null,
                sort_order: $index + 1,
                is_visible: true,
                button_text: null,
                button_url: null,
                subtitle: null,
                label_text: null,
                data: [],
            ),
            self::ALLOWED_SECTION_TYPES,
            array_keys(self::ALLOWED_SECTION_TYPES),
        );
    }

    // This method checks whether the artist page already contains every required section type.
    private function hasAllAllowedSectionTypes(array $existingTypes): bool
    {
        foreach (self::ALLOWED_SECTION_TYPES as $sectionType) {
            if (!in_array($sectionType, $existingTypes, true)) {
                return false;
            }
        }

        return true;
    }
}
