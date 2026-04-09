<?php

namespace App\ViewModels\Admin\Events;

use App\Enum\EventType;
use App\Models\Admin\Event\AdminEventSummary;
use App\ViewModels\Admin\AdminLinkActionViewModel;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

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
        public readonly array $heroActions,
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
            eventTypeOptions: self::eventTypeOptions($eventType),
            selectedEventTypeId: (string) $eventType->id(),
            totalEvents: count($items),
            eventsWithPages: count(array_filter($items, static fn(EventListItemViewModel $item): bool => $item->hasDetailPage)),
            heading: $eventType->value . ' Events',
            intro: self::intro($eventType),
            routeBase: self::routeBase($eventType),
            heroActions: self::heroActions($eventType),
            title: $eventType->value . ' Events - Haarlem Festival CMS',
        );
    }

    /**
     * @return AdminLinkActionViewModel[]
     */
    private static function heroActions(EventType $eventType): array
    {
        $actions = [
            new AdminLinkActionViewModel('/admin/cms', 'Back to Dashboard', 'btn btn-outline-light btn-lg'),
            new AdminLinkActionViewModel(self::routeBase($eventType) . '/create', 'Create Event', 'btn btn-light btn-lg'),
        ];

        if ($eventType === EventType::Dance) {
            $actions[] = new AdminLinkActionViewModel('/admin/dance/artists', 'Manage Dance Artists', 'btn btn-outline-light btn-lg');
        }

        return $actions;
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

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private static function eventTypeOptions(EventType $selected): array
    {
        return array_map(
            static fn(EventType $type): AdminSelectOptionViewModel => new AdminSelectOptionViewModel(self::routeBase($type), $type->label(), $type === $selected),
            EventType::cases(),
        );
    }
}
