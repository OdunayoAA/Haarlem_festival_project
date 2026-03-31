<?php

namespace App\Mappers\Page;

use App\Models\ArtistAlbum;
use App\Models\Image;
use App\Models\Page\AlbumCollectionSectionData;
use App\Models\Page\JazzArtistOverviewCard;
use App\Models\Page\JazzArtistOverviewSectionData;
use App\Models\Page\JazzCardSession;
use App\Models\Page\JazzSessionRow;
use App\Services\Artist\ArtistService;
use App\Services\Cms\Text\CmsTextSanitizer;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageJazzSectionMapper
{
    public function __construct(private ?PageAssetPathMapper $assetPathMapper = null)
    {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This builds the typed Jazz overview cards and uses PageAssetPathMapper for the stored Jazz event media.
    public function buildArtistOverview(?string $eventType): JazzArtistOverviewSectionData
    {
        $events = (new EventService())->findByType($eventType ?? 'Jazz');
        $eventIds = array_values(array_filter(array_map(fn($event) => $event->id, $events)));
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds);
        $images = (new ImageService())->findByEventIdsAndTypes($eventIds, ['card_image']);
        $artists = (new ArtistService())->findByEventIdsGrouped($eventIds);
        $prices = (new TicketService())->findMinPriceByEventIds($eventIds);

        return new JazzArtistOverviewSectionData(
            events: array_map(fn($event): JazzArtistOverviewCard => $this->mapOverviewCard($event, $images, $sessions, $artists, $prices), $events),
        );
    }

    // This builds the typed Jazz album collection and uses PageAssetPathMapper for each stored album cover path.
    public function buildAlbumHighlights(int $eventId): AlbumCollectionSectionData
    {
        $albums = (new ArtistService())->findAlbumsByEventId($eventId);

        return new AlbumCollectionSectionData(
            array_map(fn(ArtistAlbum $album): ArtistAlbum => $this->normalizedAlbum($album), $albums),
        );
    }

    // This maps one Jazz event into the typed overview card used by the shared Jazz landing section.
    private function mapOverviewCard($event, array $images, array $sessions, array $artists, array $prices): JazzArtistOverviewCard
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
                $eventSessions
            ),
            sessionRows: $this->sessionRows($eventSessions),
            sessionDaysAttr: $this->sessionDaysAttr($eventSessions),
            artists: $artists[$event->id] ?? [],
            minPrice: $prices[$event->id] ?? null,
            priceLabel: (($prices[$event->id] ?? null) !== null && (float) $prices[$event->id] > 0) ? 'EUR ' . number_format((float) $prices[$event->id], 2) : 'FREE',
            detailUrl: '/jazz/' . urlencode((string) $event->slug),
            programUrl: '/cart?event=' . urlencode((string) $event->id),
        );
    }

    // This maps one Jazz event session list into the typed session rows shown on the shared Jazz cards.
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

    // This builds the session-day filter string used by the shared Jazz landing card filter UI.
    private function sessionDaysAttr(array $sessions): string
    {
        $days = array_map(fn($session) => strtolower((new \DateTimeImmutable($session->sessionDate))->format('D')), $sessions);

        return implode(' ', array_values(array_unique($days)));
    }

    // This clones one stored Jazz image row while keeping only the normalized public image path needed by the frontend.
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

    // This clones one stored Jazz album while keeping only the normalized public cover path needed by the frontend.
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
