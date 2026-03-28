<?php

namespace App\ViewModels\Admin;

use App\Models\EventType;
use App\Models\Page;

final class CmsDashboardViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param CmsDashboardPageCardViewModel[] $landingPages
     * @param CmsDashboardPageCardViewModel[] $eventPages
     */
    public function __construct(
        public readonly array $eventTypeOptions,
        public readonly array $landingPages,
        public readonly array $eventPages,
        public readonly int $totalPages,
        public readonly int $landingPagesCount,
        public readonly int $eventPagesCount,
        public readonly int $totalSections,
        public readonly int $totalArtists,
        public readonly string $selectedEventType,
        public readonly string $restaurantsUrl,
        public readonly string $createRestaurantUrl,
        public readonly string $title = 'CMS Dashboard - Haarlem Festival',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    /**
     * @param Page[] $pages
     * @param \App\Models\Event[] $events
     * @param EventType[] $eventTypes
     */
    // Builds the dashboard viewmodel from the shared page/event data and the current admin filters.
    public static function fromData(
        array $pages,
        array $events,
        array $eventTypes,
        string $selectedEventType,
        int $totalArtists,
    ): self {
        $filteredPages = array_values(array_filter(
            $pages,
            static fn(Page $page): bool => self::matchesFilters($page, $selectedEventType)
        ));

        $cards = array_map(
            static fn(Page $page): CmsDashboardPageCardViewModel => CmsDashboardPageCardViewModel::fromPage(
                $page,
                $page->event_id !== null ? self::findEventById($events, $page->event_id) : null
            ),
            $filteredPages
        );

        $landingPages = array_values(array_filter(
            $cards,
            static fn(CmsDashboardPageCardViewModel $card): bool => !$card->isEventDetailPage
        ));
        $eventPages = array_values(array_filter(
            $cards,
            static fn(CmsDashboardPageCardViewModel $card): bool => $card->isEventDetailPage
        ));

        $yummyEventTypeId = self::findEventTypeIdByName($eventTypes, 'Yummy');

        return new self(
            eventTypeOptions: self::buildEventTypeOptions($eventTypes, $selectedEventType),
            landingPages: $landingPages,
            eventPages: $eventPages,
            totalPages: count($filteredPages),
            landingPagesCount: count($landingPages),
            eventPagesCount: count($eventPages),
            totalSections: array_sum(array_map(
                static fn(Page $page): int => count($page->sections),
                $filteredPages
            )),
            totalArtists: $totalArtists,
            selectedEventType: $selectedEventType,
            restaurantsUrl: $yummyEventTypeId !== null ? '/admin/events?event_type_id=' . $yummyEventTypeId : '/admin/events',
            createRestaurantUrl: $yummyEventTypeId !== null ? '/admin/events/create?event_type_id=' . $yummyEventTypeId : '/admin/events/create',
        );
    }

    /**
     * @param EventType[] $eventTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed event type filter options for the dashboard.
    private static function buildEventTypeOptions(array $eventTypes, string $selectedEventType): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All event types', $selectedEventType === ''),
        ];

        foreach ($eventTypes as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $eventType->name,
                label: $eventType->name,
                selected: strcasecmp($selectedEventType, $eventType->name) === 0,
            );
        }

        return $options;
    }

    // Applies the current dashboard filters to one shared page.
    private static function matchesFilters(Page $page, string $selectedEventType): bool
    {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        return true;
    }

    /**
     * @param \App\Models\Event[] $events
     */
    // Finds the matching shared event for one dashboard page card.
    private static function findEventById(array $events, int $eventId): ?\App\Models\Event
    {
        foreach ($events as $event) {
            if (($event->id ?? 0) === $eventId) {
                return $event;
            }
        }

        return null;
    }

    /**
     * @param EventType[] $eventTypes
     */
    // Finds the database event-type id that matches the requested CMS label.
    private static function findEventTypeIdByName(array $eventTypes, string $eventTypeName): ?int
    {
        foreach ($eventTypes as $eventType) {
            if (strcasecmp($eventType->name, $eventTypeName) === 0) {
                return $eventType->id;
            }
        }

        return null;
    }
}
