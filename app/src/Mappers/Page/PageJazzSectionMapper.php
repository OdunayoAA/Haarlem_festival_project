<?php

namespace App\Mappers\Page;

use App\Models\Database\Artist\ArtistAlbum;
use App\Models\Database\Event\Event;
use App\Models\Database\Content\Image;
use App\Models\Public\Page\AlbumCollectionSectionData;
use App\Models\Public\Page\JazzArtistOverviewCard;
use App\Models\Public\Page\JazzArtistOverviewSectionData;
use App\Models\Public\Page\JazzCardSession;
use App\Models\Public\Page\JazzSessionRow;
use App\Services\Admin\Cms\Text\CmsTextSanitizer;

final class PageJazzSectionMapper
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Builds the Jazz artist overview cards. //
    public function buildArtistOverview(
        array $events,
        array $images,
        array $sessions,
        array $artists,
        array $prices,
    ): JazzArtistOverviewSectionData {
        return new JazzArtistOverviewSectionData(
            events: array_map(
                fn(Event $event): JazzArtistOverviewCard => $this->mapOverviewCard($event, $images, $sessions, $artists, $prices),
                $events,
            ),
        );
    }

    // Builds the Jazz album highlights. //
    public function buildAlbumHighlights(array $albums): AlbumCollectionSectionData
    {
        return new AlbumCollectionSectionData(
            array_map(fn(ArtistAlbum $album): ArtistAlbum => $this->normalizedAlbum($album), $albums),
        );
    }

    // Maps one Jazz event into its overview card. //
    private function mapOverviewCard(Event $event, array $images, array $sessions, array $artists, array $prices): JazzArtistOverviewCard
    {
        $eventSessions = $sessions[$event->id] ?? [];
        $firstCardImage = ($images[$event->id] ?? [])[0] ?? null;
        $rawCardImage = trim((string) ($event->hero_image ?? ''));
        $cardImage = $rawCardImage !== '' ? $rawCardImage : (string) ($firstCardImage?->fileName ?? '');

        return new JazzArtistOverviewCard(
            id: (int) $event->id,
            title: trim((string) $event->title),
            slug: trim((string) $event->slug),
            description: $event->description,
            descriptionPlain: CmsTextSanitizer::toPlainText((string) ($event->description ?? '')),
            cardImage: $firstCardImage instanceof Image ? $this->normalizedImage($firstCardImage) : null,
            cardImageUrl: $this->assetPathMapper->normalizeStoredImagePath($cardImage),
            sessions: array_map(
                fn($session): JazzCardSession => new JazzCardSession(
                    sessionDate: (string) $session->sessionDate,
                    startTime: (string) $session->startTime,
                    endTime: (string) $session->endTime,
                ),
                $eventSessions,
            ),
            sessionRows: $this->sessionRows($eventSessions),
            sessionDaysAttr: $this->sessionDaysAttr($eventSessions),
            artists: $artists[$event->id] ?? [],
            minPrice: $prices[$event->id] ?? null,
            priceLabel: (($prices[$event->id] ?? null) !== null && (float) $prices[$event->id] > 0)
                ? 'EUR ' . number_format((float) $prices[$event->id], 2)
                : 'FREE',
            detailUrl: '/jazz/' . urlencode((string) $event->slug),
            programUrl: '/cart?event=' . urlencode((string) $event->id),
        );
    }

    // Maps the Jazz session rows shown on the cards. //
    private function sessionRows(array $sessions): array
    {
        return array_map(function ($session): JazzSessionRow {
            $date = new \DateTimeImmutable($session->sessionDate);

            return new JazzSessionRow(
                dateLabel: strtoupper($date->format('D d M')),
                timeLabel: substr((string) $session->startTime, 0, 5) . ' - ' . substr((string) $session->endTime, 0, 5),
            );
        }, $sessions);
    }

    // Builds the day filter string used on the Jazz cards. //
    private function sessionDaysAttr(array $sessions): string
    {
        $days = array_map(
            fn($session) => strtolower((new \DateTimeImmutable($session->sessionDate))->format('D')),
            $sessions,
        );

        return implode(' ', array_values(array_unique($days)));
    }

    // Keeps the public Jazz image path ready for the frontend. //
    private function normalizedImage(Image $image): Image
    {
        return new Image(
            id: $image->id,
            eventId: $image->eventId,
            fileName: $this->assetPathMapper->normalizeStoredImagePath($image->fileName),
            imageType: $image->imageType,
            altText: $image->altText,
            sortOrder: $image->sortOrder,
        );
    }

    // Keeps the public Jazz album cover path ready for the frontend. //
    private function normalizedAlbum(ArtistAlbum $album): ArtistAlbum
    {
        return new ArtistAlbum(
            id: $album->id,
            artistId: $album->artistId,
            title: $album->title,
            releaseDate: $album->releaseDate,
            description: $album->description,
            coverImage: $this->assetPathMapper->normalizeStoredImagePath((string) ($album->coverImage ?? '')),
            listenUrl: $album->listenUrl,
            sortOrder: $album->sortOrder,
            buttonText: $album->buttonText,
            artistName: $album->artistName,
        );
    }
}
