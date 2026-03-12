<?php
namespace App\Services\Jazz;

use App\Repositories\Jazz\IJazzRepository;
use App\Repositories\Jazz\JazzRepository;

class JazzService implements IJazzService
{
    public static function createDefault(): self
    {
        return new self(
            JazzRepository::createDefault()
        );
    }

    public function __construct(
        private IJazzRepository $repo
    ) {}

    public function getSectionData(string $sectionType, int $eventId): array
    {
        return match ($sectionType) {
            'hero_banner' => [],
            'about_section' => [],
            'artist_overview' => [
                'events' => $this->repo->getArtistCards(),
            ],
            'festival_passes' => [
                'passes' => $this->repo->getFestivalPasses(),
            ],
            'event_hero' => [
                'event' => $this->repo->getEventHero($eventId),
            ],
            'event_meta' => [
                'sessions' => $this->repo->getEventMeta($eventId),
            ],
            'event_description' => [
                'event' => $this->repo->getEventDescription($eventId),
            ],
            'albums_highlights' => [
                'albums' => $this->repo->getEventAlbums($eventId),
            ],
            'gallery' => [
                'images' => $this->repo->getEventGallery($eventId),
            ],
            default => [],
        };
    }
}