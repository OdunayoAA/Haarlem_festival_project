<?php

namespace App\Services\Dance;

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

    public function getArtistDetailPage(string $slug): array
    {
        $artist = $this->artistService->findBySlug($slug);

        if (!$artist) {
            throw new \RuntimeException("Artist not found: {$slug}");
        }

        $page = $this->pageService->getPage($slug);
        $albums = $this->artistService->findAlbumsByArtistId($artist->id);
        $media = $this->artistService->findMediaByArtistId($artist->id);
        $schedule = $this->artistService->findScheduleByArtistId($artist->id);
        $stats = $this->artistService->findStatsByArtistId($artist->id);

        return [
            'artist' => $artist,
            'page' => $page,
            'albums' => $albums,
            'media' => $media,
            'schedule' => $schedule,
            'stats' => $stats,
        ];
    }
}