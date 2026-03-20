<?php

namespace App\ViewModels\Admin\Events;

use App\Models\Cms\CmsManagedEvent;

final class EventListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly string $heroImage,
        public readonly bool $hasDetailPage,
        public readonly string $detailPageLabel,
        public readonly int $sectionsCount,
        public readonly string $editUrl,
        public readonly string $sectionsUrl,
        public readonly string $deleteAction,
    ) {}

    // Maps one managed event into the admin event list card viewmodel.
    public static function fromManagedEvent(CmsManagedEvent $managedEvent): self
    {
        $event = $managedEvent->event;

        return new self(
            id: (int) ($event->id ?? 0),
            title: $event->title,
            slug: $event->slug,
            eventType: $event->eventTypeName ?? 'Event',
            heroImage: trim((string) ($event->hero_image ?? '')),
            hasDetailPage: $managedEvent->pageId !== null,
            detailPageLabel: $managedEvent->pageId !== null
                ? 'Page #' . $managedEvent->pageId
                : 'Detail page will be created automatically',
            sectionsCount: $managedEvent->sectionsCount,
            editUrl: '/admin/events/' . (int) ($event->id ?? 0) . '/edit',
            sectionsUrl: $managedEvent->pageId !== null
                ? '/admin/pages/' . (int) $managedEvent->pageId . '/sections'
                : '',
            deleteAction: '/admin/events/' . (int) ($event->id ?? 0) . '/delete',
        );
    }
}
