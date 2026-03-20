<?php

namespace App\ViewModels\Admin\Events;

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
}
