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

        if ($page->id !== null && $this->pageSectionRepository->findByPageId($page->id) === []) {
            $this->seedDefaultSections($page->id, $pageDefinitionId);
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
        $templatePage = $this->pageRepository->findTemplatePageByDefinitionId($pageDefinitionId);

        if ($templatePage?->id === null) {
            throw new CmsPageException('The Dance artist page template is missing its content blocks.');
        }

        foreach ($this->pageSectionRepository->findByPageId($templatePage->id) as $templateSection) {
            $this->pageSectionRepository->create(new PageSection(
                id: null,
                page_id: $pageId,
                section_type: $templateSection->section_type,
                title: $templateSection->title,
                content: null,
                image_url: null,
                sort_order: $templateSection->sort_order,
                is_visible: $templateSection->is_visible,
                button_text: $templateSection->button_text,
                button_url: $templateSection->button_url,
                subtitle: $templateSection->subtitle,
                label_text: $templateSection->label_text,
                data: [],
            ));
        }
    }
}
