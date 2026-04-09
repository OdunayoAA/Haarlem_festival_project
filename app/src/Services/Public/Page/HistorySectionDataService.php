<?php

namespace App\Services\Public\Page;

use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;
use App\Models\Public\Page\HistoryLocationCard;
use App\Models\Public\Page\HistoryLocationsSectionData;
use App\Models\Public\Page\HistoryScheduleRow;
use App\Models\Public\Page\HistoryTicketCard;
use App\Models\Public\Page\HistoryTicketsSectionData;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Services\Admin\Cms\Text\CmsTextSanitizer;
use App\Services\Public\Event\IEventService;
use App\Services\Session\ISessionService;
use App\Services\Commerce\Ticket\ITicketService;
use App\Mappers\Page\PageAssetPathMapper;

final class HistorySectionDataService implements IHistorySectionDataService
{
    private const WALKING_TOUR_EVENT_ID = 46;
    private const DEFAULT_VENUE_ZOOM = 17;

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private PageAssetPathMapper $assetPathMapper,
        private IEventService $eventService,
        private ISessionService $sessionService,
        private ITicketService $ticketService,
        private ILocationRepository $locationRepository,
    ) {}

    /**
     * Loads the History location cards shown on the landing stroll section.
     */
    public function buildLocations(): HistoryLocationsSectionData
    {
        $historyPages = $this->loadVenuePages();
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

    /**
     * Loads the History detail pages eligible to render as venue cards.
     *
     * Filters out the shared walking-tour event so that only individual venues
     * appear on the locations strip.
     *
     * @return Page[]
     */
    private function loadVenuePages(): array
    {
        return array_values(array_filter(
            $this->pageRepository->findAllPages(),
            static function (Page $page): bool {
                $isHistoryDetail = $page->pageDefinitionCode === 'detail-history-event';
                $hasEvent = ($page->eventId ?? 0) > 0;
                $isSharedTour = ((int) ($page->eventId ?? 0)) === self::WALKING_TOUR_EVENT_ID;

                return $isHistoryDetail && $hasEvent && !$isSharedTour;
            },
        ));
    }

    /**
     * Loads the History tickets section from the stored CMS payload and builds the cart price lookup.
     */
    public function buildTickets(PageSection $section): HistoryTicketsSectionData
    {
        $payload = $this->payload($section->content ?? null);
        $events = $this->eventService->findByType('History');
        $eventIds = array_values(array_filter(array_map(static fn($event): ?int => $event->id, $events)));
        $sessions = $this->sessionService->findGroupedByEventIds($eventIds, 100);
        $eventId = $this->resolveEventId($payload, $events, $sessions);
        $eventSessions = $sessions[$eventId] ?? [];

        return new HistoryTicketsSectionData(
            eventId: $eventId,
            intro: trim((string) ($payload['intro'] ?? '')),
            ticketCards: $this->cardsFromPayload($payload),
            sessions: array_map(fn($session): HistoryScheduleRow => $this->scheduleRow($session), $eventSessions),
            days: $this->stringList($payload['days'] ?? []),
            times: $this->stringList($payload['times'] ?? []),
            languages: $this->stringList($payload['languages'] ?? []),
            maxSpots: (int) ($payload['max_spots'] ?? 0),
            ticketPriceLookup: $this->buildPriceLookup($eventSessions, $eventId),
            dayDateMap: $this->buildDayDateMap($eventSessions),
        );
    }

    /**
     * Maps one History detail page into the public location card.
     */
    private function locationCard(Page $page, array $events, array $sessions, array $locations): ?HistoryLocationCard
    {
        $event = $events[(int) $page->eventId] ?? null;

        if ($event === null) {
            return null;
        }

        $sections = $page->id !== null ? $this->pageSectionRepository->findPageSectionsByPageId($page->id) : [];
        $heroSection = $this->findSection($sections, 'history_detail_hero');
        $locationSection = $this->findSection($sections, 'history_detail_location');
        $payload = $this->payload($locationSection?->content ?? null);
        $location = $this->resolveSessionLocation($page, $sessions, $locations);
        $slug = trim((string) ($page->slug ?? $event->slug));
        $joinedAddress = trim((string) ($location?->fullAddress() ?? ''));

        return new HistoryLocationCard(
            title: trim((string) ($page->title ?? $event->title)),
            slug: $slug,
            subtitle: $this->subtitle((string) ($event->description ?? '')),
            address: $joinedAddress,
            displayAddress: $this->resolveDisplayAddress($payload, $joinedAddress),
            viewUrl: $slug !== '' ? '/history/' . $slug : '',
            imageUrl: $this->assetPathMapper->normalizeStoredImagePath((string) ($heroSection?->imageUrl ?? $event->hero_image ?? '')),
            lat: $this->coordinateValue($payload['lat'] ?? null),
            lng: $this->coordinateValue($payload['lng'] ?? null),
            zoom: $this->zoomValue($payload['zoom'] ?? null),
            hasMap: $this->hasValidCoordinates($payload),
        );
    }

    /**
     * Looks up the venue location by walking the first session attached to the page event.
     */
    private function resolveSessionLocation(Page $page, array $sessions, array $locations): ?object
    {
        $firstSession = ($sessions[(int) $page->eventId] ?? [])[0] ?? null;

        if ($firstSession?->locationId === null) {
            return null;
        }

        return $locations[(int) $firstSession->locationId] ?? null;
    }

    /**
     * Reads the CMS-managed display address, falling back to the joined locations table value.
     *
     * @param array<string, mixed> $payload
     */
    private function resolveDisplayAddress(array $payload, string $joinedAddress): string
    {
        $cmsAddress = trim((string) ($payload['display_address'] ?? ''));

        return $cmsAddress !== '' ? $cmsAddress : $joinedAddress;
    }

    /**
     * Casts a stored coordinate that may have been written as int, float, or string.
     */
    private function coordinateValue(mixed $value): float
    {
        if (!is_numeric($value)) {
            return 0.0;
        }

        return (float) $value;
    }

    /**
     * Casts a stored zoom value, falling back to the default venue zoom.
     */
    private function zoomValue(mixed $value): int
    {
        if (!is_numeric($value)) {
            return self::DEFAULT_VENUE_ZOOM;
        }

        return (int) $value;
    }

    /**
     * Tells whether a venue payload carries usable map coordinates.
     *
     * @param array<string, mixed> $payload
     */
    private function hasValidCoordinates(array $payload): bool
    {
        return is_numeric($payload['lat'] ?? null) && is_numeric($payload['lng'] ?? null);
    }

    /**
     * Picks the History event owning the shared schedule Ã¢â‚¬â€ prefers the CMS-stored id, falls back to the event with the most sessions.
     */
    private function resolveEventId(array $payload, array $events, array $sessions): int
    {
        $storedId = (int) ($payload['event_id'] ?? 0);

        if ($storedId > 0 && isset($sessions[$storedId])) {
            return $storedId;
        }

        return $this->mainScheduleEventId($events, $sessions);
    }

    /**
     * Picks the History event that owns the largest set of sessions.
     */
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

    /**
     * Maps one History session into the public schedule row.
     */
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

    /**
     * Builds the rich Figma ticket cards from the stored CMS payload.
     *
     * @return HistoryTicketCard[]
     */
    private function cardsFromPayload(array $payload): array
    {
        $rawTickets = is_array($payload['tickets'] ?? null) ? $payload['tickets'] : [];
        $cards = [];

        foreach ($rawTickets as $index => $ticket) {
            if (!is_array($ticket)) {
                continue;
            }

            $cards[] = $this->cardFromRow($ticket, $index);
        }

        return $cards;
    }

    /**
     * Maps one stored ticket row into the typed Figma card.
     */
    private function cardFromRow(array $ticket, int $index): HistoryTicketCard
    {
        $title = trim((string) ($ticket['title'] ?? 'Ticket'));
        $isFamily = str_contains(strtolower($title), 'family');

        return new HistoryTicketCard(
            title: $title,
            subtitle: trim((string) ($ticket['subtitle'] ?? '')),
            priceLabel: trim((string) ($ticket['price_label'] ?? '')),
            price: (float) ($ticket['price'] ?? 0),
            perks: $this->stringList($ticket['perks'] ?? []),
            ticketTypeId: $isFamily ? 4 : 1,
            btnText: trim((string) ($ticket['btn_text'] ?? 'Buy Ticket')),
            btnColor: trim((string) ($ticket['btn_color'] ?? '#24140C')),
            btnTextColor: trim((string) ($ticket['btn_text_color'] ?? '#FFFFFF')),
            cardBg: trim((string) ($ticket['card_bg'] ?? '#FFFFFF')),
            borderColor: trim((string) ($ticket['border_color'] ?? '#24140C')),
            image: trim((string) ($ticket['image'] ?? '')),
            note: $isFamily ? 'Up to 4 people' : 'Per person',
            spotLabel: $isFamily ? '4 spots per ticket' : '1 spot per ticket',
        );
    }

    /**
     * Builds the client-side lookup dictionary keyed by date|time|language|ticketTypeId.
     *
     * @param Session[] $eventSessions
     * @return array<string, int>
     */
    private function buildPriceLookup(array $eventSessions, int $eventId): array
    {
        if ($eventId <= 0 || $eventSessions === []) {
            return [];
        }

        $sessionIds = array_map(static fn($session): int => (int) $session->id, $eventSessions);
        $pricesBySession = $this->ticketService->findPricingBySessionIds($sessionIds);
        $sessionIndex = $this->indexSessionsById($eventSessions);
        $lookup = [];

        foreach ($pricesBySession as $sessionId => $prices) {
            $session = $sessionIndex[$sessionId] ?? null;

            if ($session === null) {
                continue;
            }

            $this->appendPriceLookupKeys($lookup, $session, $prices);
        }

        return $lookup;
    }

    /**
     * Indexes a session list by id for O(1) lookups.
     *
     * @param Session[] $eventSessions
     * @return array<int, Session>
     */
    private function indexSessionsById(array $eventSessions): array
    {
        $index = [];

        foreach ($eventSessions as $session) {
            $index[(int) $session->id] = $session;
        }

        return $index;
    }

    /**
     * Appends one session's price rows into the public lookup dictionary.
     *
     * @param array<string, int> $lookup
     * @param TicketPrice[] $prices
     */
    private function appendPriceLookupKeys(array &$lookup, Session $session, array $prices): void
    {
        foreach ($prices as $price) {
            $key = $this->priceLookupKey($session, (int) $price->ticketTypeId);
            $lookup[$key] = (int) $price->id;
        }
    }

    /**
     * Builds one lookup key from a session and ticket type.
     */
    private function priceLookupKey(Session $session, int $ticketTypeId): string
    {
        return $session->sessionDate
            . '|' . substr((string) $session->startTime, 0, 5)
            . '|' . trim((string) ($session->language ?? ''))
            . '|' . $ticketTypeId;
    }

    /**
     * Builds the day-name to ISO-date map used by the modal dropdowns.
     *
     * @param Session[] $eventSessions
     * @return array<string, string>
     */
    private function buildDayDateMap(array $eventSessions): array
    {
        $map = [];

        foreach ($eventSessions as $session) {
            $date = new \DateTimeImmutable($session->sessionDate);
            $map[$date->format('l')] = $session->sessionDate;
        }

        return $map;
    }

    /**
     * Loads the session locations used by the History cards.
     */
    private function findLocations(array $sessions): array
    {
        $locationIds = [];

        foreach ($sessions as $eventSessions) {
            $firstSession = $eventSessions[0] ?? null;

            if (($firstSession?->locationId ?? 0) > 0) {
                $locationIds[] = (int) $firstSession->locationId;
            }
        }

        return $this->locationRepository->findLocationsByIds(array_values(array_unique($locationIds)));
    }

    /**
     * Finds the first section of the selected type.
     */
    private function findSection(array $sections, string $type): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $type) {
                return $section;
            }
        }

        return null;
    }

    /**
     * Reads one stored JSON payload.
     */
    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Trims and filters a mixed list into clean strings.
     *
     * @return string[]
     */
    private function stringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $clean = [];

        foreach ($value as $item) {
            $text = trim((string) $item);

            if ($text !== '') {
                $clean[] = $text;
            }
        }

        return $clean;
    }

    /**
     * Builds the short subtitle shown on the History cards.
     */
    private function subtitle(string $description): string
    {
        $plain = trim(CmsTextSanitizer::toPlainText($description));

        return mb_strlen($plain) > 90 ? mb_substr($plain, 0, 87) . '...' : $plain;
    }
}

