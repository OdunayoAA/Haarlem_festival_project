<?php

namespace App\Services\Dance;

use App\Repositories\Dance\DanceRepository;

final class DanceService
{
    private DanceRepository $repository;

    public function __construct()
    {
        $this->repository = new DanceRepository();
    }

    public function getSectionData(SectionType $sectionType, int $eventId): array
    {
        return [];
    }

    public function getLandingPage(): array
    {
        $page = $this->repository->findLandingPage();
        if ($page === null) {
            return [
                'page' => null,
                'sections' => [],
                'events' => [],
                'artists' => [],
                'programCards' => [],
            ];
        }

        $sections = $this->repository->findLandingSections($page->id ?? 0);
        $events = $this->repository->findDanceEvents();
        $artists = $this->repository->findAllDanceArtists();
        $programCards = $this->repository->findDanceProgramCards();
        $artistsByEvent = $this->repository->findArtistsGroupedByEvent();
            
        return [
            'page' => $page,
            'sections' => $sections,
            'events' => $events,
            'artists' => $artists,
            'programCards' => $programCards,
            'artistsByEvent' => $artistsByEvent,
        ];
    }

    public function getArtistPageData(string $slug): array
    {
        $artist = $this->repository->findArtistBySlug($slug);

        if ($artist === null) {
            return [
                'artist' => null,
                'sessions' => [],
            ];
        }

        $sessions = $this->repository->findSessionsByArtistId($artist->id ?? 0);

        return [
            'artist' => $artist,
            'sessions' => $sessions,
        ];
    }

    /** @return array[] */
    public function getEventDetailData(string $slug): array
    {
        $event = $this->repository->findEventBySlug($slug);

        if ($event === null){
            return [
                'event' => null,
                'page' => null,
                'sections' => [],
                'sessions' => [],
                'artists' => [],
                'ticketPrices' => [],
                'images' => [],
            ];
        }

        $page = $this->repository->findDetailPageByEventId($event->id ?? 0);
        $sections = $page ? $this->repository->findDetailSections($page->id ?? 0) : [];
        $sessions = $this->repository->findSessionsByEventId($event->id ?? 0);
        $artists = $this->repository->findArtistsByEventId($event->id ?? 0);
        $ticketPrices = $this->repository->findTicketPricesByEventId($event->id ?? 0);
        $images = $this->repository->findImagesByEventId($event->id ?? 0);

        return [
            'event' => $event,
            'detail_page' => $page,
            'sections' => $sections,
            'sessions' => $sessions,
            'artists' => $artists,
            'ticketPrices' => $ticketPrices,
            'images' => $images,
        ];
    }
}