<?php

namespace App\Repository\Jazz;

interface IJazzRepository
{
    // Old version
    
    //public function getLandingHero(int $pageId): ?array;

    //public function getAboutSection(int $pageId): ?array;


    public function getArtistCards(): array;

    public function getFestivalPasses(): array;

    public function getEventHero(int $eventId): ?array;

    public function getEventMeta(int $eventId): array;

    public function getEventDescription(int $eventId): ?array;

    public function getEventAlbums(int $eventId): array;

    public function getEventGallery(int $eventId): array;
}