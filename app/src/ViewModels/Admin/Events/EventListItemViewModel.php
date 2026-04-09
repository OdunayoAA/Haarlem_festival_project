<?php

namespace App\ViewModels\Admin\Events;

use App\Enum\EventType;
use App\Models\Admin\Event\AdminEventSummary;
use App\ViewModels\Admin\AdminLinkActionViewModel;

final class EventListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly bool $hasDetailPage,
        public readonly string $statusLabel,
        public readonly string $detailPageLabel,
        public readonly int $sectionsCount,
        public readonly array $actions,
        public readonly string $deleteAction,
    ) {}

    // Maps one new admin event summary into the list card viewmodel. //
    public static function fromSummary(AdminEventSummary $summary): self
    {
        $event = $summary->event;
        $eventType = EventType::fromId((int) $event->event_type_id);
        $routeBase = self::routeBase($eventType);
        return new self(
            id: (int) ($event->id ?? 0),
            title: $event->title,
            slug: $event->slug,
            eventType: $event->eventTypeName ?? $eventType?->value ?? 'Event',
            hasDetailPage: $summary->pageId !== null,
            statusLabel: $summary->pageId !== null ? 'Detail page ready' : 'Event only',
            detailPageLabel: $summary->pageId !== null ? 'Page ' . $summary->pageId : 'Detail page will be created automatically',
            sectionsCount: $summary->sectionsCount,
            actions: self::actions($eventType, $routeBase, (int) ($event->id ?? 0)),
            deleteAction: $routeBase . '/' . (int) ($event->id ?? 0) . '/delete',
        );
    }

    /**
     * @return AdminLinkActionViewModel[]
     */
    private static function actions(?EventType $eventType, string $routeBase, int $eventId): array
    {
        $actions = [new AdminLinkActionViewModel($routeBase . '/' . $eventId . '/edit', 'Edit Event', 'btn btn-dark')];
        $detailEditUrl = self::detailEditUrl($eventType, $eventId);
        if ($detailEditUrl !== '') {
            $actions[] = new AdminLinkActionViewModel($detailEditUrl, 'Edit Detail Page', 'btn btn-outline-dark');
        }
        return $actions;
    }

    // Resolves the fixed domain route base for one event type. //
    private static function routeBase(?EventType $eventType): string
    {
        return '/admin/' . match ($eventType) {
            EventType::Jazz => 'jazz',
            EventType::Stories => 'story',
            EventType::Yummy => 'yummy',
            EventType::History => 'history',
            EventType::Dance => 'dance',
            default => 'events',
        } . '/events';
    }

    // Resolves the detail-page edit URL for one event type. //
    private static function detailEditUrl(?EventType $eventType, int $eventId): string
    {
        return match ($eventType) {
            EventType::Jazz, EventType::Stories, EventType::Yummy, EventType::History => self::routeBase($eventType) . '/' . $eventId . '/page',
            default => '',
        };
    }
}
