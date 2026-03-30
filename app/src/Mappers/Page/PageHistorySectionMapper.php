<?php

namespace App\Mappers\Page;

use App\Models\Page;
use App\Models\Page\HistoryLocationCard;
use App\Models\Page\HistoryLocationsSectionData;
use App\Models\Page\HistoryScheduleRow;
use App\Models\Page\HistoryTicketCard;
use App\Models\Page\HistoryTicketsSectionData;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Cms\Text\CmsTextSanitizer;
use App\Services\Event\EventService;
use App\Services\Session\SessionService;
use App\Services\Ticket\TicketService;

final class PageHistorySectionMapper
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
        private ?PageAssetPathMapper $assetPathMapper = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This builds the typed History landing location cards and uses PageAssetPathMapper for the stored History media.
    public function buildLocations(): HistoryLocationsSectionData
    {
        $historyPages = array_values(array_filter(
            $this->pageRepository->findAll(),
            static fn(Page $page): bool => $page->pageDefinitionCode === 'detail-history-event' && ($page->eventId ?? 0) > 0,
        ));
        $eventIds = array_values(array_map(static fn(Page $page): int => (int) $page->eventId, $historyPages));
        $events = (new EventService())->findByIds($eventIds);
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds, 1);
        $locations = $this->findLocations($sessions);

        return new HistoryLocationsSectionData(
            locations: array_values(array_filter(array_map(fn(Page $page) => $this->mapLocationCard($page, $events, $sessions, $locations), $historyPages))),
        );
    }

    // This builds the typed History ticket cards and landing schedule rows for the shared History landing page.
    public function buildTickets(): HistoryTicketsSectionData
    {
        $events = (new EventService())->findByType('History');
        $eventIds = array_values(array_filter(array_map(static fn($event): ?int => $event->id, $events)));
        $sessions = (new SessionService())->findGroupedByEventIds($eventIds, 100);
        $eventId = $this->mainScheduleEventId($events, $sessions);
        $ticketPrices = $eventId > 0 ? (new TicketService())->findPricingByEventId($eventId) : [];

        return new HistoryTicketsSectionData(
            eventId: $eventId,
            ticketCards: $this->ticketCards($ticketPrices),
            sessions: array_map(fn($session): HistoryScheduleRow => $this->scheduleRow($session), $sessions[$eventId] ?? []),
        );
    }

    // This maps one History detail page into the typed location card shown on the shared History landing page.
    private function mapLocationCard(Page $page, array $events, array $sessions, array $locations): ?HistoryLocationCard
    {
        $event = $events[(int) $page->eventId] ?? null;

        if ($event === null) {
            return null;
        }

        $sections = $page->id !== null ? $this->pageSectionRepository->findByPageId($page->id) : [];
        $heroSection = $this->findSection($sections, 'history_detail_hero');
        $locationSection = $this->findSection($sections, 'history_detail_location');
        $payload = $this->payload($locationSection?->content ?? null);
        $firstSession = ($sessions[(int) $page->eventId] ?? [])[0] ?? null;
        $location = $firstSession?->locationId !== null ? ($locations[(int) $firstSession->locationId] ?? null) : null;

        return new HistoryLocationCard(
            title: trim((string) ($page->title ?? $event->title)),
            slug: trim((string) ($page->slug ?? $event->slug)),
            subtitle: $this->subtitle((string) ($event->description ?? '')),
            address: trim((string) ($location?->fullAddress() ?? '')),
            imageUrl: $this->assetPathMapper->normalizeStoredImagePath((string) ($heroSection?->imageUrl ?? $event->hero_image ?? '')),
            lat: (float) ($payload['lat'] ?? 0),
            lng: (float) ($payload['lng'] ?? 0),
            zoom: (int) ($payload['zoom'] ?? 17),
            hasMap: isset($payload['lat'], $payload['lng']),
        );
    }

    // This resolves the History event that owns the shared landing schedule table.
    private function mainScheduleEventId(array $events, array $sessions): int
    {
        $eventId = 0;
        $largest = -1;

        foreach ($events as $event) {
            $candidateId = (int) ($event->id ?? 0);
            $count = count($sessions[$candidateId] ?? []);

            if ($count > $largest) {
                $largest = $count;
                $eventId = $candidateId;
            }
        }

        return $eventId;
    }

    // This maps one History ticket row into the typed schedule row used by the shared History ticket table.
    private function scheduleRow($session): HistoryScheduleRow
    {
        $date = new \DateTimeImmutable($session->sessionDate);

        return new HistoryScheduleRow(
            id: (int) $session->id,
            dayLabel: $date->format('l'),
            dateLabel: $date->format('d M Y'),
            timeLabel: substr((string) $session->startTime, 0, 5) . ' - ' . substr((string) $session->endTime, 0, 5),
            language: trim((string) ($session->language ?? '')),
            availableSeats: (int) ($session->availableSeats ?? 0),
            totalSeats: (int) ($session->totalSeats ?? 0),
        );
    }

    // This maps the stored History ticket-price rows into the typed cards used by the shared History landing page.
    private function ticketCards(array $ticketPrices): array
    {
        $cards = [];

        foreach ($ticketPrices as $ticketPrice) {
            $ticketTypeId = (int) ($ticketPrice->ticketTypeId ?? 0);

            if ($ticketTypeId <= 0 || isset($cards[$ticketTypeId])) {
                continue;
            }

            $ticketType = trim((string) ($ticketPrice->ticketType ?? 'Ticket'));
            $isFamily = str_contains(strtolower($ticketType), 'family');
            $cards[$ticketTypeId] = new HistoryTicketCard(
                title: $ticketType,
                priceLabel: 'EUR ' . number_format((float) $ticketPrice->price, 2),
                note: $isFamily ? 'Up to 4 people' : 'Per person',
                spotLabel: $isFamily ? '4 spots per ticket' : '1 spot per ticket',
            );
        }

        return array_values($cards);
    }

    // This resolves the live History venue rows used by the shared History location cards.
    private function findLocations(array $sessions): array
    {
        $locationIds = [];

        foreach ($sessions as $eventSessions) {
            $firstSession = $eventSessions[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        return (new LocationRepository())->findByIds(array_values(array_unique($locationIds)));
    }

    // This finds the first stored section of the requested type from one History detail page.
    private function findSection(array $sections, string $type): mixed
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $type) {
                return $section;
            }
        }

        return null;
    }

    // This decodes one History structured payload into an array for the shared History location card mapper.
    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);

        return is_array($decoded) ? $decoded : [];
    }

    // This builds the short History subtitle shown on the shared History landing venue cards.
    private function subtitle(string $description): string
    {
        $plain = trim(CmsTextSanitizer::toPlainText($description));

        return mb_strlen($plain) > 90 ? mb_substr($plain, 0, 87) . '...' : $plain;
    }
}
