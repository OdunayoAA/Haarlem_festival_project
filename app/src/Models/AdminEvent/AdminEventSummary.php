<?php

namespace App\Models\AdminEvent;

use App\Models\Event;

final class AdminEventSummary
{
    public function __construct(
        public readonly Event $event,
        public readonly ?int $pageId,
        public readonly int $sectionsCount,
    ) {}
}
