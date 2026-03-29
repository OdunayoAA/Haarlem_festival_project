<?php

namespace App\Mappers\Page;

use App\Models\Event;
use App\Models\Session;
use App\Models\SessionWithLocation;
use App\Models\Story\StoryEventAggregate;
use App\Models\Story\StoryLandingCardData;
use App\Models\Story\StoryScheduleDayGroup;
use App\Models\Story\StoryScheduleEntry;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Location\LocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Event\EventService;
use App\Services\Image\ImageService;
use App\Services\Ticket\TicketService;

final class PageEventSectionMapper
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?ISessionRepository $sessionRepository = null,
        private ?ILocationRepository $locationRepository = null,
        private ?EventService $eventService = null,
        private ?TicketService $ticketService = null,
        private ?ImageService $imageService = null,
        private ?PageAssetPathMapper $assetPathMapper = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->sessionRepository = $sessionRepository ?? new SessionRepository();
        $this->locationRepository = $locationRepository ?? new LocationRepository();
        $this->eventService = $eventService ?? new EventService();
        $this->ticketService = $ticketService ?? new TicketService();
        $this->imageService = $imageService ?? new ImageService();
        $this->assetPathMapper = $assetPathMapper ?? new PageAssetPathMapper();
    }

    // This builds the typed Story landing cards used by the shared story_cards section.
    public function buildLandingCards(): array
    {
        return $this->mapLandingCards($this->buildAggregates());
    }

    // This builds the typed Story schedule day groups used by the shared schedule page.
    public function buildScheduleGroups(): array
    {
        $groupEntries = [];
        $groupOrder = [];

        foreach ($this->buildAggregates() as $aggregate) {
            $this->appendAggregateEntries($aggregate, $groupEntries, $groupOrder);
        }

        return $this->buildSortedGroups($groupEntries, $groupOrder);
    }

    // This builds the shared Story detail runtime data for the Story detail schedule section.
    public function buildDetailSectionData(int $eventId): array
    {
        return [
            'event' => $this->eventService->findById($eventId),
            'sessions' => $this->getSessionsForEvent($eventId),
            'prices' => $this->ticketService->findPricingByEventId($eventId),
            'images' => $this->getImagesForEvent($eventId),
        ];
    }

    // This loads the full Story event aggregates needed by the shared Story page mapper.
    private function buildAggregates(): array
    {
        $aggregates = [];

        foreach ($this->eventService->findByType('Stories') as $event) {
            $aggregate = $this->buildAggregate($event);

            if ($aggregate !== null) {
                $aggregates[] = $aggregate;
            }
        }

        return $aggregates;
    }

    // This builds one Story event aggregate from shared page, session, price, and image records.
    private function buildAggregate(Event $event): ?StoryEventAggregate
    {
        if (($event->id ?? 0) <= 0) {
            return null;
        }

        return new StoryEventAggregate(
            event: $event,
            page: $this->pageRepository->findByEventId((int) $event->id),
            sessions: $this->getSessionsForEvent((int) $event->id),
            prices: $this->ticketService->findPricingByEventId((int) $event->id),
            images: $this->getImagesForEvent((int) $event->id),
        );
    }

    // This loads Story sessions and maps them into the shared SessionWithLocation model.
    private function getSessionsForEvent(int $eventId): array
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $locationIds = array_values(array_unique(array_map(
            static fn(Session $session): int => (int) $session->locationId,
            $sessions
        )));
        $locations = $locationIds === [] ? [] : $this->locationRepository->findByIds($locationIds);

        return array_map(
            fn(Session $session): SessionWithLocation => $this->mapSessionWithLocation($session, $locations),
            $sessions
        );
    }

    // This loads the Story detail and landing image set used by the shared Story page mapper.
    private function getImagesForEvent(int $eventId): array
    {
        return $this->imageService->findByEventAndTypes($eventId, [
            'card_image',
            'detail_hero',
            'gallery_1',
            'gallery_2',
            'gallery_3',
        ]);
    }

    // This maps the Story event aggregates into the typed landing cards shown on /stories.
    private function mapLandingCards(array $aggregates): array
    {
        $cards = [];

        foreach ($aggregates as $aggregate) {
            $card = $this->mapLandingCard($aggregate);

            if ($card !== null) {
                $cards[] = $card;
            }
        }

        return $cards;
    }

    // This maps one Story event aggregate into one typed landing card model.
    private function mapLandingCard(StoryEventAggregate $aggregate): ?StoryLandingCardData
    {
        if ($aggregate->page?->slug === null || trim($aggregate->page->slug) === '') {
            return null;
        }

        $firstSession = $aggregate->sessions[0] ?? null;

        return new StoryLandingCardData(
            eventId: (int) $aggregate->event->id,
            title: trim((string) $aggregate->event->title),
            href: '/stories/' . $aggregate->page->slug,
            meta: trim((string) $aggregate->event->description),
            time: $this->formatSessionTime($firstSession),
            location: $firstSession?->locationName ?? '',
            price: $this->formatPriceRange($aggregate->prices),
            image: $this->resolveScheduleImagePath($aggregate->images, $aggregate->event->hero_image),
            imageAlt: trim((string) $aggregate->event->title),
            dayFilters: $this->resolveLandingDayFilters($aggregate->sessions),
            languageFilters: $this->resolveLandingLanguageFilters($aggregate->sessions),
            ageFilter: $this->resolveLandingAgeFilterForGroup($aggregate->sessions),
        );
    }

    // This appends one Story aggregate into the grouped schedule entry buckets.
    private function appendAggregateEntries(StoryEventAggregate $aggregate, array &$groupEntries, array &$groupOrder): void
    {
        if ($aggregate->page?->slug === null || $aggregate->page->slug === '' || $aggregate->sessions === []) {
            return;
        }

        foreach ($aggregate->sessions as $session) {
            $dayKey = $this->formatDayKey($session);
            $dayLabel = $this->formatDayLabel($session);
            $groupOrder[$dayKey] = $groupOrder[$dayKey] ?? $session->sessionDate;
            $groupEntries[$dayKey]['label'] = $dayLabel;
            $groupEntries[$dayKey]['entries'][] = $this->mapScheduleEntry($aggregate, $session, $dayKey, $dayLabel);
        }
    }

    // This maps one Story aggregate and session into one typed schedule entry.
    private function mapScheduleEntry(StoryEventAggregate $aggregate, SessionWithLocation $session, string $dayKey, string $dayLabel): StoryScheduleEntry
    {
        return new StoryScheduleEntry(
            dayKey: $dayKey,
            dayLabel: $dayLabel,
            dayShortLabel: $this->formatDayShortLabel($session),
            eventTitle: trim((string) $aggregate->event->title),
            eventSummary: trim((string) $aggregate->event->description),
            timeLabel: $this->formatSessionTime($session),
            venueName: $session->locationName,
            venueAddress: $this->formatVenueAddress($session),
            ageLabel: $this->resolveAgeLabel($aggregate->sessions),
            languageLabel: $this->resolveLanguageLabel($session),
            priceLabel: $this->formatPriceRange($aggregate->prices),
            detailHref: '/stories/' . $aggregate->page->slug,
            detailLabel: 'View details',
            imagePath: $this->resolveScheduleImagePath($aggregate->images, $aggregate->event->hero_image),
            imageAlt: trim((string) $aggregate->event->title),
        );
    }

    // This builds and sorts the final Story schedule groups from the grouped bucket structure.
    private function buildSortedGroups(array $groupEntries, array $groupOrder): array
    {
        $groups = [];

        foreach ($groupEntries as $dayKey => $group) {
            $entries = $group['entries'] ?? [];
            usort($entries, fn(StoryScheduleEntry $left, StoryScheduleEntry $right): int => $this->compareEntries($left, $right));
            $groups[] = new StoryScheduleDayGroup(
                dayKey: (string) $dayKey,
                dayLabel: trim((string) ($group['label'] ?? '')),
                anchorId: 'story-schedule-' . (string) $dayKey,
                entries: $entries,
            );
        }

        usort(
            $groups,
            fn(StoryScheduleDayGroup $left, StoryScheduleDayGroup $right): int => strcmp(
                $groupOrder[$left->dayKey] ?? '',
                $groupOrder[$right->dayKey] ?? ''
            )
        );

        return $groups;
    }

    // This maps one raw Story session and its live location into SessionWithLocation.
    private function mapSessionWithLocation(Session $session, array $locations): SessionWithLocation
    {
        $location = $locations[$session->locationId] ?? null;

        return new SessionWithLocation(
            id: $session->id,
            eventId: $session->eventId,
            sessionDate: $session->sessionDate,
            startTime: $session->startTime,
            endTime: $session->endTime,
            language: $session->language,
            totalSeats: $session->totalSeats,
            availableSeats: $session->availableSeats,
            remarks: $session->remarks,
            locationName: $location?->name ?? '',
            locationAddress: $location?->address ?? '',
            locationCity: $location?->city ?? '',
        );
    }

    // This formats the shared Story ticket prices into one public label.
    private function formatPriceRange(array $prices): string
    {
        if ($prices === []) {
            return '';
        }

        $values = array_map(static fn($price): float => $price->finalPrice(), $prices);
        $min = min($values);
        $max = max($values);

        if ($max <= 0.0) {
            return 'Pay as you like';
        }

        if ($min === $max) {
            return 'EUR ' . number_format($min, 2);
        }

        return 'EUR ' . number_format($min, 2) . ' - EUR ' . number_format($max, 2);
    }

    // This formats one Story session time range into the shared public label.
    private function formatSessionTime(?SessionWithLocation $session): string
    {
        if ($session === null) {
            return '';
        }

        return substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5);
    }

    // This formats the schedule day key for one Story session.
    private function formatDayKey(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtolower(date('l', $timestamp)) : strtolower($session->sessionDate);
    }

    // This formats the schedule day label for one Story session.
    private function formatDayLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? date('l', $timestamp) : $session->sessionDate;
    }

    // This formats the short Story schedule day label for one session.
    private function formatDayShortLabel(SessionWithLocation $session): string
    {
        $timestamp = strtotime($session->sessionDate);

        return $timestamp !== false ? strtoupper(date('D', $timestamp)) : strtoupper(substr($session->sessionDate, 0, 3));
    }

    // This formats one Story venue address line from the shared location fields.
    private function formatVenueAddress(SessionWithLocation $session): string
    {
        return $this->firstNonEmpty([
            trim($session->locationAddress . ', ' . $session->locationCity, ', '),
            $session->locationAddress,
            $session->locationCity,
        ]);
    }

    // This resolves the Story landing day filters from the live session list.
    private function resolveLandingDayFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $day = $this->formatDayLabel($session);

            if ($day !== '' && !in_array($day, $labels, true)) {
                $labels[] = $day;
            }
        }

        return $labels;
    }

    // This resolves the Story landing language filters from the live session list.
    private function resolveLandingLanguageFilters(array $sessions): array
    {
        $labels = [];

        foreach ($sessions as $session) {
            $language = $this->resolveLanguageLabel($session);

            if ($language !== '' && !in_array($language, $labels, true)) {
                $labels[] = $language;
            }
        }

        return $labels;
    }

    // This resolves the Story landing age filter shared by one grouped Story card.
    private function resolveLandingAgeFilterForGroup(array $sessions): string
    {
        foreach ($sessions as $session) {
            $remarks = trim((string) $session->remarks);

            if ($remarks !== '' && preg_match('/(\d+)(?:\+|\s*-\s*\d+)/', $remarks, $matches) === 1) {
                return $matches[1] . '+';
            }
        }

        return '';
    }

    // This resolves the Story schedule age label from the session remarks.
    private function resolveAgeLabel(array $sessions): string
    {
        foreach ($sessions as $session) {
            if ($session->remarks !== null && preg_match('/(\d+\+|\d+-\d+)/', $session->remarks, $matches) === 1) {
                return $matches[1];
            }
        }

        return '';
    }

    // This resolves the Story schedule language label from one shared Story session.
    private function resolveLanguageLabel(SessionWithLocation $session): string
    {
        return strtoupper(trim((string) $session->language));
    }

    // This resolves the Story schedule image path from the live image set or event hero.
    private function resolveScheduleImagePath(array $images, ?string $eventImage): string
    {
        $eventPath = $this->normalizePublicImagePath($eventImage);

        if ($eventPath !== '') {
            return $eventPath;
        }

        foreach (['card_image', 'detail_hero', 'gallery_1'] as $imageType) {
            foreach ($images as $image) {
                if ($image->imageType !== $imageType) {
                    continue;
                }

                $imagePath = $this->normalizePublicImagePath($image->fileName);

                if ($imagePath !== '') {
                    return $imagePath;
                }
            }
        }

        return '';
    }

    // This compares two Story schedule entries by time first and title second.
    private function compareEntries(StoryScheduleEntry $left, StoryScheduleEntry $right): int
    {
        $comparison = strcmp($left->timeLabel, $right->timeLabel);

        if ($comparison !== 0) {
            return $comparison;
        }

        return strcmp($left->eventTitle, $right->eventTitle);
    }

    // This normalizes one stored Story image value into the shared public image path format.
    private function normalizePublicImagePath(?string $value): string
    {
        $path = trim((string) $value);

        return $path === '' ? '' : $this->assetPathMapper->normalizeStoredImagePath($path);
    }

    // This returns the first non-empty shared Story value from one ordered list.
    private function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            $text = trim((string) $value);

            if ($text !== '') {
                return $text;
            }
        }

        return '';
    }
}
