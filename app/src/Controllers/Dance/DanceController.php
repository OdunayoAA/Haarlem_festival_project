<?php

namespace App\Controllers\Dance;

use App\Services\Dance\DanceService;

final class DanceController
{
    private DanceService $danceServ;

    public function __construct()
    {
        $this->danceServ = new DanceService();
    }

    public function index(): void
    {
        $data = $this->danceServ->getLandingPage();
        $page = $data['page'];
        $sections = $data['sections'];
        $events = $data['events'];
        $artists = $data['artists'];
        $programCards = $data['programCards'];
        $artistsByEvent = $data['artistsByEvent'];

        require __DIR__ . '/../../Views/dance/index.php';
    }

    public function detail(array $params): void
    {
        $slug = (string)($params['slug'] ?? '');

        $data = $this->danceServ->getEventDetailData($slug);

        if ($data['event'] === null) {
            http_response_code(404);
            echo "Dance event not found";
            return;
        }

        $event = $data['event'];
        $page = $data['page'];
        $sections = $data['sections'];
        $sessions = $data['sessions'];
        $artists = $data['artists'];
        $ticketPrices = $data['ticketPrices'];
        $images = $data['images'];

        require __DIR__ . '/../../Views/dance/detail.php';
    }

    public function artist(array $params): void
    {
        $slug = (string)($params['slug'] ?? '');

        $data = $this->danceServ->getArtistPageData($slug);

        if ($data['artist'] === null) {
            http_response_code(404);
            echo 'Artist not found';
            return;
        }

        $artist = $data['artist'];
        $sessions = $data['sessions'];

        require __DIR__ . '/../../Views/dance/artist.php';
    }
}