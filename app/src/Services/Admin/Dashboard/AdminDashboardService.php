<?php

namespace App\Services\Admin\Dashboard;

use App\Models\Admin\Dashboard\AdminDashboardState;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class AdminDashboardService implements IAdminDashboardService
{
    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new ArtistRepository());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private IArtistRepository $artistRepository,
    ) {}

    // Loads the simple CMS dashboard counts from the real DB-backed CMS rows. //
    public function getState(): AdminDashboardState
    {
        $pages = $this->pageRepository->findAllPages();

        return new AdminDashboardState(
            totalPages: count($pages),
            landingPagesCount: count(array_filter($pages, static fn($page): bool => $page->eventId === null)),
            eventPagesCount: count(array_filter($pages, static fn($page): bool => $page->eventId !== null)),
            totalSections: $this->totalSections($pages),
            totalArtists: count($this->artistRepository->findForDanceCms()),
        );
    }

    // Counts the stored section rows for the selected page collection. //
    private function totalSections(array $pages): int
    {
        $total = 0;

        foreach ($pages as $page) {
            $total += count($this->pageSectionRepository->findPageSectionsByPageId((int) ($page->id ?? 0)));
        }

        return $total;
    }
}

