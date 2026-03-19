<?php

namespace App\ViewModels\Admin\Pages;

final class PageListItemViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly string $eventId,
        public readonly int $sectionsCount,
    ) {}
}