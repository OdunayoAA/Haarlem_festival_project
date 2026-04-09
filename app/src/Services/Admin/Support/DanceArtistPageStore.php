<?php

namespace App\Services\Admin\Support;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Models\Database\Artist\Artist;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\PageSectionCatalog;

final class DanceArtistPageStore
{
    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new PageSectionCatalog());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private PageSectionCatalog $catalog,
    ) {}

    // Ensures the fixed dance artist detail page exists. //
    public function ensure(Artist $artist, int $userId, ?string $previousSlug = null): void
    {
        $page = $previousSlug !== null && $previousSlug !== '' ? $this->pageRepository->findDanceArtistDetailBySlug($previousSlug) : null;
        $page ??= ($artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null);
        $page === null ? $this->createDetailPage($artist, $userId) : $this->updateDetailPage($page, $artist, $userId);
    }

    // Deletes the fixed dance artist detail page. //
    public function delete(Artist $artist): void
    {
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Creates the fixed dance artist detail page and sections. //
    private function createDetailPage(Artist $artist, int $userId): void
    {
        $page = new Page(page_definition_id: $this->loadDefinitionId(), event_type_id: EventType::Dance->id(), title: $artist->name, slug: $artist->slug, created_by: $userId);
        $pageId = $this->pageRepository->create($page);
        foreach ($this->catalog->forPageDefinition('detail-dance-artist') as $index => $type) {
            $this->pageSectionRepository->create(new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1));
        }
    }

    // Updates the fixed dance artist detail page metadata. //
    private function updateDetailPage(Page $page, Artist $artist, int $userId): void
    {
        $page->page_definition_id = $this->loadDefinitionId();
        $page->event_type_id = EventType::Dance->id();
        $page->title = $artist->name;
        $page->slug = $artist->slug;
        $page->created_by = $page->created_by > 0 ? $page->created_by : $userId;
        $this->pageRepository->update($page);
    }

    // Loads the fixed dance artist detail page definition id. //
    private function loadDefinitionId(): int
    {
        $definitionId = $this->pageRepository->findPageDefinitionIdByCode('detail-dance-artist');

        if ($definitionId !== null) {
            return $definitionId;
        }

        throw new ConflictException('The fixed Dance artist detail page definition is missing.');
    }
}
