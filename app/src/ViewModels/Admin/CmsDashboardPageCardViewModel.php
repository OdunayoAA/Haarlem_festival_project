<?php

namespace App\ViewModels\Admin;

final class CmsDashboardPageCardViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $eventType,
        public readonly string $eventLabel,
        public readonly string $pageKindLabel,
        public readonly int $sectionsCount,
        public readonly string $sectionSummary,
        public readonly string $editUrl,
        public readonly string $sectionsUrl,
        public readonly bool $isEventDetailPage,
    ) {}
}
