<?php

namespace App\Mappers\Page;

use App\Models\Database\Event\Event;
use App\Models\Public\Page\ArtistCollectionSectionData;
use App\Models\Public\Page\DanceProgramArtist;
use App\Models\Public\Page\DanceProgramCard;
use App\Models\Public\Page\DanceProgramSectionData;

final class PageDanceSectionMapper
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Builds the Dance artist section. //
    public function buildArtists(array $artists): ArtistCollectionSectionData
    {
        return new ArtistCollectionSectionData($artists);
    }

    // Builds the Dance program cards. //
    public function buildProgram(array $events, array $sessions, array $artists, array $locations): DanceProgramSectionData
    {
        $cards = array_values(array_filter(array_map(
            fn(Event $event) => $this->mapProgramCard($event, $sessions[$event->id] ?? [], $artists[$event->id] ?? [], $locations),
            $events,
        )));

        return new DanceProgramSectionData($cards);
    }

    // Maps one Dance event into its program card. //
    private function mapProgramCard(Event $event, array $sessions, array $artists, array $locations): ?DanceProgramCard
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
}
