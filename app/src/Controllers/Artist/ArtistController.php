<?php

namespace App\Controllers\Artist;

use App\Services\Dance\IDanceService;
use App\Services\Dance\DanceService;

final class ArtistController
{
    private IDanceService $danceService;

    public function __construct(?IDanceService $danceService = null)
    {
        $this->danceService = $danceService ?? new DanceService();
    }

    public function detail(array $params): void
    {
        $slug = $params['slug'] ?? null;

        if (!$slug) {
            http_response_code(404);
            exit('Artist not found');
        }

        try {
            $data = $this->danceService->getArtistDetailPage($slug);
        } catch (\RuntimeException $e) {
            http_response_code(500);
            exit($e->getMessage());
        }

        $artist = $data['artist'];
        $page = $data['page'];
        $albums = $data['albums'];
        $media = $data['media'];
        $schedule = $data['schedule'];
        $stats = $data['stats'];

        $title = $artist->name . ' - Dance - Haarlem Festival';
        $css = '/css/dance/artist-detail.css';
        $viewFolder = 'dance';

        require __DIR__ . '/../../Views/dance/artist_detail.php';
    }
}