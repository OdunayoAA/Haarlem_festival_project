<?php

namespace App\ViewModels\Admin\Events;

use App\Enum\EventType;
use App\Models\Admin\Event\AdminEventSummary;

final class EventIndexViewModel
{
    /**
     * @param EventListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly array $eventTypeOptions,
        public readonly string $selectedEventTypeId,
        public readonly int $totalEvents,
        public readonly int $eventsWithPages,
        public readonly string $heading,
        public readonly string $intro,
        public readonly string $routeBase,
        public readonly bool $showArtistsLink,
        public readonly string $title,
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    /**
     * @param AdminEventSummary[] $summaries
     */
    // Builds the domain event library viewmodel. //
    public static function fromSummaries(array $summaries, EventType $eventType): self
    {
        $items = array_map(static fn(AdminEventSummary $summary): EventListItemViewModel => EventListItemViewModel::fromSummary($summary), $summaries);
        return new self(
            items: $items,
            eventTypeOptions: [],
            selectedEventTypeId: '',
            totalEvents: count($items),
            eventsWithPages: count(array_filter($items, static fn(EventListItemViewModel $item): bool => $item->hasDetailPage)),
            heading: $eventType->value . ' Events',
            intro: self::intro($eventType),
            routeBase: self::routeBase($eventType),
            showArtistsLink: $eventType === EventType::Dance,
            title: $eventType->value . ' Events - Haarlem Festival CMS',
        );
    }

    // Resolves the event library intro copy for one domain. //
    private static function intro(EventType $eventType): string
    {
        return $eventType === EventType::Dance
            ? 'Create, edit, upload media, and delete the real dance program events. Dance artist detail pages stay in the Dance artist library.'
            : 'Create, edit, upload media, and delete the real ' . strtolower($eventType->value) . ' events that feed the public site.';
    }

    // Resolves the route base for one domain event library. //
    private static function routeBase(EventType $eventType): string
    {
        return '/admin/' . ($eventType === EventType::Stories ? 'story' : strtolower($eventType->value)) . '/events';
    }
}
