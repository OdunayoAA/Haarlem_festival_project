<?php

namespace App\ViewModels\Admin\Events;

final class EventTypeTemplateViewModel
{
    /**
     * @param string[] $defaultSectionLabels
     * @param string[] $mediaSlotLabels
     */
    public function __construct(
        public readonly string $eventTypeId,
        public readonly string $eventTypeLabel,
        public readonly array $defaultSectionLabels,
        public readonly array $mediaSlotLabels,
    ) {}
}
