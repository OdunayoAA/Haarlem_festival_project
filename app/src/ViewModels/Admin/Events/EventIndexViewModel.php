<?php

namespace App\ViewModels\Admin\Events;

use App\Models\Cms\CmsManagedEvent;
use App\Models\EventType;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class EventIndexViewModel
{
    /**
     * @param EventListItemViewModel[] $items
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     */
    public function __construct(
        public readonly array $items,
        public readonly array $eventTypeOptions,
        public readonly string $selectedEventTypeId,
        public readonly int $totalEvents,
        public readonly int $eventsWithPages,
        public readonly string $title = 'Events - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    /**
     * @param CmsManagedEvent[] $managedEvents
     * @param EventType[] $eventTypes
     */
    // Builds the event library viewmodel from the shared managed-event records and the current filter.
    public static function fromManagedEvents(array $managedEvents, array $eventTypes, string $selectedEventTypeId): self
    {
        $items = array_map(
            static fn(CmsManagedEvent $managedEvent): EventListItemViewModel => EventListItemViewModel::fromManagedEvent($managedEvent),
            $managedEvents
        );

        if ($selectedEventTypeId !== '') {
            $items = array_values(array_filter(
                $items,
                static fn(EventListItemViewModel $item): bool => self::matchesSelectedEventType($managedEvents, $item->id, $selectedEventTypeId)
            ));
        }

        return new self(
            items: $items,
            eventTypeOptions: self::buildEventTypeOptions($eventTypes, $selectedEventTypeId),
            selectedEventTypeId: $selectedEventTypeId,
            totalEvents: count($items),
            eventsWithPages: count(array_filter($items, static fn(EventListItemViewModel $item): bool => $item->hasDetailPage)),
        );
    }

    // Builds the empty event library state used when the event CMS query fails.
    public static function empty(string $selectedEventTypeId): self
    {
        return new self(
            items: [],
            eventTypeOptions: [new AdminSelectOptionViewModel('', 'All event types', true)],
            selectedEventTypeId: $selectedEventTypeId,
            totalEvents: 0,
            eventsWithPages: 0,
        );
    }

    /**
     * @param EventType[] $eventTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed event type filter choices for the event library.
    private static function buildEventTypeOptions(array $eventTypes, string $selectedEventTypeId): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All event types', $selectedEventTypeId === ''),
        ];

        foreach ($eventTypes as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($eventType->id ?? 0),
                label: $eventType->name,
                selected: $selectedEventTypeId === (string) ($eventType->id ?? 0),
            );
        }

        return $options;
    }

    /**
     * @param CmsManagedEvent[] $managedEvents
     */
    // Checks whether one event card belongs to the currently selected event type.
    private static function matchesSelectedEventType(array $managedEvents, int $eventId, string $selectedEventTypeId): bool
    {
        foreach ($managedEvents as $managedEvent) {
            if (($managedEvent->event->id ?? 0) === $eventId) {
                return (string) $managedEvent->event->event_type_id === $selectedEventTypeId;
            }
        }

        return false;
    }
}
