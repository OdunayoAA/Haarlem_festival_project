<?php

namespace App\Services\History;

use App\Repositories\History\IHistoryRepository;
use App\Repositories\History\HistoryRepository;
use App\Repositories\Image\IImageRepository;
use App\Repositories\Image\ImageRepository;

class HistoryService implements IHistoryService
{
    public static function createDefault(): self
    {
        return new self(
            HistoryRepository::createDefault(),
            ImageRepository::createDefault(),
        );
    }

    public function __construct(
        private IHistoryRepository $repo,
        private IImageRepository   $imageRepo,
    ) {}

    public function getSectionData(string $sectionType, int $eventId): array
    {

        return match ($sectionType) {

            // Landing page sections

            'hero_banner' => [
                'image' => $this->imageRepo->findByEventAndTypes(
                    $eventId, ['hero_section_bg']
                )[0] ?? null,
            ],

            'about_section' => [
                'image' => $this->imageRepo->findByEventAndTypes(
                    $eventId, ['card_image']
                )[0] ?? null,
            ],

            'explore_section' => [],

            'stroll_section' => [],

            'location_cards' => [
                'locations' => $this->repo->getTourLocations(),
            ],

            'tickets_section' => [
                'tickets'  => $this->repo->getTicketTypes(),
                'sessions' => $this->repo->getTourSessions(),
            ],

            // Detail page sections

            'history_section' => [
                'image' => $this->imageRepo->findByEventAndTypes(
                    $eventId, ['detail_history']
                )[0] ?? null,
            ],

            'relevance_section' => [
                'image' => $this->imageRepo->findByEventAndTypes(
                    $eventId, ['detail_relevance']
                )[0] ?? null,
            ],

            'location_section' => [
                'location' => $this->repo->getLocationByEventId($eventId),
            ],

            default => [],
        };
    }
}