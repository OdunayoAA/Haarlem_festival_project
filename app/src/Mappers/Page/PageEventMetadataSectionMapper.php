<?php

namespace App\Mappers\Page;

use App\Models\Page\EventDescriptionSectionData;
use App\Models\Page\EventMetaNamedItem;
use App\Models\Page\EventMetaSectionData;
use App\Models\Page\EventMetaSession;
use App\Models\Page\FestivalPassesSectionData;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\Hall\HallRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Event\EventService;
use App\Services\Ticket\TicketService;

final class PageEventMetadataSectionMapper
{
    public function __construct(
        private ?PageAssetPathMapper $assetPathMapper = null,
        private ?PageSectionLinkMapper $linkMapper = null,
    )
    {
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
        $this->linkMapper = $linkMapper ?? new PageSectionLinkMapper();
    }

    // This builds the typed event-meta data for the shared public event detail page.
    public function buildEventMeta(int $eventId): EventMetaSectionData
    {
        $sessions = (new SessionRepository())->findByEventId($eventId);
        $prices = (new TicketService())->findMinPriceByEventIds([$eventId]);
        $hallIds = array_values(array_filter(array_map(fn($session) => $session->hallId, $sessions)));
        $halls = (new HallRepository())->findByIds($hallIds);

        return new EventMetaSectionData(
            event: (new EventService())->findById($eventId),
            sessions: array_map(fn($session): EventMetaSession => $this->mapEventMetaSession($session, $halls, $prices), $sessions),
            min_price: $prices[$eventId] ?? null,
        );
    }

    // This builds the typed event-description data for the shared public event detail page.
    public function buildEventDescription(int $eventId): EventDescriptionSectionData
    {
        return new EventDescriptionSectionData(
            event: (new EventService())->findById($eventId),
            artists: (new ArtistService())->findByEventId($eventId),
        );
    }

    // This builds the typed festival-pass data and uses PageAssetPathMapper for each stored pass image path.
    public function buildFestivalPasses(int $eventId, ?string $eventType): FestivalPassesSectionData
    {
        $eventTypeId = [
            'Jazz' => 1,
            'Yummy' => 2,
            'Dance' => 3,
            'Stories' => 4,
            'History' => 5,
        ][$eventType] ?? null;
        $passes = $eventTypeId !== null ? (new FestivalPassRepository())->findVisibleByEventTypeId($eventTypeId) : [];

        foreach ($passes as $pass) {
            $pass->imageUrl = $this->assetPathMapper->normalizeStoredImagePath($pass->imageUrl ?? '');
            $pass->buttonUrl = $this->linkMapper->mapFestivalPassButtonUrl($eventId, $pass->buttonUrl);
        }

        return new FestivalPassesSectionData(
            event: (new EventService())->findById($eventId),
            passes: $passes,
        );
    }

    // This maps one raw event session into the typed EventMetaSession used by the shared detail metadata view.
    private function mapEventMetaSession($session, array $halls, array $prices): EventMetaSession
    {
        $location = (new LocationRepository())->findById($session->locationId);
        $hall = $session->hallId !== null ? ($halls[$session->hallId] ?? null) : null;
        $date = new \DateTimeImmutable($session->sessionDate);
        $price = (float) ($prices[$session->eventId] ?? 0);
        $locationLabel = !empty($hall?->name) ? $hall->name : ($location?->name ?? '');

        return new EventMetaSession(
            id: (int) $session->id,
            eventId: (int) $session->eventId,
            sessionDate: (string) $session->sessionDate,
            startTime: (string) $session->startTime,
            endTime: (string) $session->endTime,
            dayLabel: $date->format('l'),
            dateLabel: $date->format('d F Y'),
            startTimeLabel: substr((string) $session->startTime, 0, 5),
            endTimeLabel: substr((string) $session->endTime, 0, 5),
            language: $session->language,
            minPrice: $prices[$session->eventId] ?? null,
            priceLabel: $price <= 0 ? 'FREE' : 'EUR ' . number_format($price, 2),
            locationLabel: $locationLabel,
            location: $location !== null ? new EventMetaNamedItem((string) $location->name) : null,
            hall: $hall !== null ? new EventMetaNamedItem((string) $hall->name) : null,
        );
    }
}
