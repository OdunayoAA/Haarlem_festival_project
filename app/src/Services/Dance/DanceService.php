<?php

namespace App\Services\Dance;

use App\Exceptions\PageNotFoundException;
use App\Models\Dance\DanceArtistDetailPageData;
use App\Services\Artist\IArtistService;
use App\Services\Artist\ArtistService;
use App\Services\Page\IPageService;
use App\Services\Page\PageService;

final class DanceService implements IDanceService
{
    public static function createDefault(): self
    {
        return new self(ArtistService::createDefault(), PageService::createDefault());
    }

    public function __construct(
        private IArtistService $artistService,
        private IPageService $pageService,
    ) {}

    // Loads the typed Dance artist detail page data used by the public artist controller.
    public function getArtistDetailPage(string $slug): DanceArtistDetailPageData
    {
        $artistDetails = $this->artistService->getArtistDetailsBySlug($slug);

        if ($artistDetails === null) {
            throw new PageNotFoundException("Artist not found: {$slug}");
        }

        return new DanceArtistDetailPageData(
            artist: $artistDetails->artist,
            page: $this->pageService->getDanceArtistDetailPage($slug),
            albums: $artistDetails->albums,
            media: $artistDetails->media,
            schedule: $artistDetails->schedule,
            stats: $artistDetails->stats,
        );
    }
}
