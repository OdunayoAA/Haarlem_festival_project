<?php

namespace App\Models\Admin\Event;

use App\Models\Database\Event\Event;

final class AdminEventSummary
{
    public function __construct(
        public readonly Event $event,
        public readonly ?int $pageId,
        public readonly int $sectionsCount,
    ) {}
}
