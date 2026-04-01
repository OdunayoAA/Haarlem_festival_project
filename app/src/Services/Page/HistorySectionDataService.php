<?php

namespace App\Services\Page;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Page\HistoryLocationCard;
use App\Models\Page\HistoryLocationsSectionData;
use App\Models\Page\HistoryScheduleRow;
use App\Models\Page\HistoryTicketCard;
use App\Models\Page\HistoryTicketsSectionData;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Services\Cms\Text\CmsTextSanitizer;
use App\Services\Event\IEventService;
use App\Services\Session\ISessionService;
use App\Services\Ticket\ITicketService;
use App\Mappers\Page\PageAssetPathMapper;

final class HistorySectionDataService implements IHistorySectionDataService
{
    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private PageAssetPathMapper $assetPathMapper,
        private IEventService $eventService,
        private ISessionService $sessionService,
        private ITicketService $ticketService,
        private ILocationRepository $locationRepository,
    ) {}

    // Loads the History location cards.
    public function buildLocations(): HistoryLocationsSectionData
    {
        $historyPages = array_values(array_filter(
            $this->pageRepository->findAll(),
            static fn(Page $page): bool => $page->pageDefinitionCode === 'detail-history-event' && ($page->eventId ?? 0) > 0,
        ));
        $eventIds = array_values(array_map(static fn(Page $page): int => (int) $page->eventId, $historyPages));
        $events = $this->eventService->findByIds($eventIds);
        $sessions = $this->sessionService->findGroupedByEventIds($eventIds, 1);
        $locations = $this->findLocations($sessions);

        return new HistoryLocationsSectionData(
            locations: array_values(array_filter(array_map(
                fn(Page $page): ?HistoryLocationCard => $this->locationCard($page, $events, $sessions, $locations),
                $historyPages,
            ))),
        );
    }

    // Loads the History tickets section.
    public function buildTickets(): HistoryTicketsSectionData
    {
        $events = $this->eventService->findByType('History');
        $eventIds = array_values(array_filter(array_map(static fn($event): ?int => $event->id, $events)));
        $sessions = $this->sessionService->findGroupedByEventIds($eventIds, 100);
        $eventId = $this->mainScheduleEventId($events, $sessions);
        $ticketPrices = $eventId > 0 ? $this->ticketService->findPricingByEventId($eventId) : [];

        return new HistoryTicketsSectionData(
            eventId: $eventId,
            ticketCards: $this->ticketCards($ticketPrices),
            sessions: array_map(fn($session): HistoryScheduleRow => $this->scheduleRow($session), $sessions[$eventId] ?? []),
        );
    }

    // Maps one History detail page into the public location card.
    private function locationCard(Page $page, array $events, array $sessions, array $locations): ?HistoryLocationCard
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

    // Picks the History event that owns the shared schedule.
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

    // Maps one History session into the public schedule row.
    private function scheduleRow(object $session): HistoryScheduleRow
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

    // Maps the stored History ticket rows into public ticket cards.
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

    // Loads the session locations used by the History cards.
    private function findLocations(array $sessions): array
    {
        $locationIds = [];

        foreach ($sessions as $eventSessions) {
            $firstSession = $eventSessions[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        return $this->locationRepository->findByIds(array_values(array_unique($locationIds)));
    }

    // Finds the first section of the selected type.
    private function findSection(array $sections, string $type): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $type) {
                return $section;
            }
        }

        return null;
    }

    // Reads one stored JSON payload.
    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);

        return is_array($decoded) ? $decoded : [];
    }

    // Builds the short subtitle shown on the History cards.
    private function subtitle(string $description): string
    {
        $plain = trim(CmsTextSanitizer::toPlainText($description));

        return mb_strlen($plain) > 90 ? mb_substr($plain, 0, 87) . '...' : $plain;
    }
}
