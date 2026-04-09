<?php

namespace App\ViewModels\Admin;

final class CmsDashboardEventCardViewModel
{
    /**
     * @param AdminLinkActionViewModel[] $actions
     */
    public function __construct(
        public readonly string $eventTypeKey,
        public readonly string $kind,
        public readonly string $badge,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $meta,
        public readonly array $actions,
        public readonly bool $useDetailStyle = true,
    ) {}
}
