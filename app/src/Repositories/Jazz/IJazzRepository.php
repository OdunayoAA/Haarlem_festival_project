<?php

namespace App\Repositories\Jazz;

interface IJazzRepository
{
    public function getArtistCards(): array;

    public function getFestivalPasses(): array;

    public function getEventHero(int $eventId): ?array;

    public function getEventMeta(int $eventId): array;

    public function getEventDescription(int $eventId): ?array;

    public function getEventAlbums(int $eventId): array;

    public function getEventGallery(int $eventId): array;
}