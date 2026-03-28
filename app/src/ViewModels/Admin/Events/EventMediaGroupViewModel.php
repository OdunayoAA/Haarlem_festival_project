<?php

namespace App\ViewModels\Admin\Events;

final class EventMediaGroupViewModel
{
    /**
     * @param EventMediaSlotViewModel[] $slots
     */
    public function __construct(
        public readonly string $eventTypeId,
        public readonly string $eventTypeLabel,
        public readonly array $slots,
    ) {}
}
