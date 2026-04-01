<?php

namespace App\Services\Dance;

use App\Exceptions\PageNotFoundException;
use App\Models\Dance\DanceArtistDetailPageData;
use App\Services\Artist\ArtistService;
use App\Services\Page\PageService;

final class DanceService implements IDanceService
{
    private ArtistService $artistService;
    private PageService $pageService;

    public function __construct()
    {
        $this->artistService = new ArtistService();
        $this->pageService = new PageService();
    }

    // Loads the typed Dance artist detail page data used by the public artist controller.
    public function getArtistDetailPage(string $slug): DanceArtistDetailPageData
    {
        $artist = $this->artistService->findBySlug($slug);

        if (!$artist) {
            throw new PageNotFoundException("Artist not found: {$slug}");
        }

        return new DanceArtistDetailPageData(
            artist: $artist,
            page: $this->pageService->getDanceArtistDetailPage($slug),
            albums: $this->artistService->findAlbumsByArtistId((int) $artist->id),
            media: $this->artistService->findMediaByArtistId((int) $artist->id),
            schedule: $this->artistService->findScheduleByArtistId((int) $artist->id),
            stats: $this->artistService->findStatsByArtistId((int) $artist->id),
        );
    }
}
