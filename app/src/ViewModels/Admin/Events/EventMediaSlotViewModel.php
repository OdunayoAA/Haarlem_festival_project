<?php

namespace App\ViewModels\Admin\Events;

final class EventMediaSlotViewModel
{
    public function __construct(
        public readonly string $imageType,
        public readonly string $label,
        public readonly string $helpText,
        public readonly string $currentValue,
        public readonly string $currentPreviewUrl,
        public readonly string $error,
    ) {}
}
