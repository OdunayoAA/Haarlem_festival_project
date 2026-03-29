<?php

namespace App\Mappers\Page;

use App\Models\Page\ArtistCollectionSectionData;
use App\Models\Page\DanceProgramArtist;
use App\Models\Page\DanceProgramCard;
use App\Models\Page\DanceProgramSectionData;
use App\Repositories\Location\LocationRepository;
use App\Services\Artist\ArtistService;
use App\Services\Event\EventService;
use App\Services\Session\SessionService;

final class PageDanceSectionMapper
{
    public function __construct(private ?PageAssetPathMapper $assetPathMapper = null)
    {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This builds the typed Dance artist collection used by the shared Dance landing page.
    public function buildArtists(): ArtistCollectionSectionData
    {
        return new ArtistCollectionSectionData((new ArtistService())->findForDanceCms());
    }

    // This builds the typed Dance program cards and uses PageAssetPathMapper for the stored Dance card images.
    public function buildProgram(): DanceProgramSectionData
    {
        $events = (new EventService())->findByType('Dance');
        $eventIds = array_values(array_filter(array_map(fn($event) => $event->id, $events)));
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds, 50);
        $artists = (new ArtistService())->findByEventIdsGrouped($eventIds);
        $locations = $this->findLocations($events, $sessions);
        $cards = array_values(array_filter(array_map(fn($event) => $this->mapProgramCard($event, $sessions[$event->id] ?? [], $artists[$event->id] ?? [], $locations), $events)));

        return new DanceProgramSectionData($cards);
    }

    // This maps one Dance event into the typed program card used by the shared Dance landing page.
    private function mapProgramCard($event, array $sessions, array $artists, array $locations): ?DanceProgramCard
    {
        $firstSession = $sessions[0] ?? null;

        if ($firstSession === null) {
            return null;
        }

        $mappedArtists = array_map(
            fn($artist): DanceProgramArtist => new DanceProgramArtist(
                name: trim((string) ($artist->name ?? '')),
                slug: trim((string) ($artist->slug ?? '')),
                image_url: trim((string) ($artist->imageUrl ?? '')),
            ),
            $artists,
        );

        return new DanceProgramCard(
            id: (int) $event->id,
            title: trim((string) $event->title),
            slug: trim((string) $event->slug),
            card_image: $this->assetPathMapper->normalizeStoredImagePath((string) ($event->hero_image ?? '')),
            hero_image: $this->assetPathMapper->normalizeStoredImagePath((string) ($event->hero_image ?? '')),
            session_date: (string) $firstSession->sessionDate,
            start_time: (string) $firstSession->startTime,
            end_time: (string) $firstSession->endTime,
            location_name: trim((string) ($locations[$firstSession->locationId]->name ?? 'Venue')),
            day: strtolower(date('l', strtotime((string) $firstSession->sessionDate))),
            artists: $mappedArtists,
            is_multi_artist: count($mappedArtists) > 1,
            artists_popup_json: json_encode($mappedArtists, JSON_UNESCAPED_SLASHES) ?: '[]',
        );
    }

    // This resolves the first live venue per Dance event so the program cards use the shared session source of truth.
    private function findLocations(array $events, array $sessions): array
    {
        $locationIds = [];

        foreach ($events as $event) {
            $firstSession = ($sessions[$event->id] ?? [])[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        return (new LocationRepository())->findByIds(array_values(array_unique($locationIds)));
    }
}
