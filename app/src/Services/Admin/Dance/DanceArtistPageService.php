<?php

namespace App\Services\Admin\Dance;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Mappers\Dance\DanceArtistPageRequestMapper;
use App\Mappers\Dance\DanceArtistPageSectionMapper;
use App\Models\Admin\Dance\DanceArtistPageState;
use App\Models\Database\Artist\Artist;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class DanceArtistPageService implements IDanceArtistPageService
{
    public static function createDefault(): self
    {
        return new self(
            new ArtistRepository(),
            new PageRepository(),
            new PageSectionRepository(),
            new DanceArtistPageSectionMapper(),
            new DanceArtistPageRequestMapper(),
        );
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private DanceArtistPageSectionMapper $sections,
        private DanceArtistPageRequestMapper $requests,
    ) {}

    // Get: Loads one linked dance artist detail page and its stored sections. //
    public function getArtistPageState(int $artistId): DanceArtistPageState
    {
        $page = $this->loadRequiredArtistPage($artistId);
        return new DanceArtistPageState(
            trim((string) ($page->title ?? '')),
            trim((string) ($page->slug ?? '')),
            $this->sections->toInput($this->loadSections((int) $page->id)),
        );
    }

    // Post: Updates the stored section rows for one linked dance artist detail page. //
    public function updateArtistPage(int $artistId, array $post): DanceArtistPageState
    {
        $page = $this->loadRequiredArtistPage($artistId);
        $sections = $this->loadSections((int) $page->id);
        $stored = $this->sections->toInput($sections);
        $input = $this->requests->fromRequest($post, $stored);
        $this->sections->apply($sections, $input);
        $this->saveSections($sections);
        return $this->getArtistPageState($artistId);
    }

    // Loads the linked artist row used by the detail editor. //
    public function requireArtist(int $artistId): Artist
    {
        $artist = $this->artistRepository->findById($artistId);

        if ($artist === null) {
            throw new NotFoundException('The selected artist could not be found.');
        }

        return $artist;
    }

    // Loads the linked dance artist detail page by artist slug. //
    private function loadRequiredArtistPage(int $artistId)
    {
        $artist = $this->requireArtist($artistId);
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;

        if ($page === null || $page->pageDefinitionCode !== 'detail-dance-artist') {
            throw new ConflictException('The selected artist is missing its fixed detail page.');
        }

        if ($page->title === null || trim($page->title) === '') {
            $page->title = $artist->name;
        }

        return $page;
    }

    // Loads the stored sections for one linked dance artist page by type. //
    private function loadSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->updatePageSection($section);
        }
    }
}

