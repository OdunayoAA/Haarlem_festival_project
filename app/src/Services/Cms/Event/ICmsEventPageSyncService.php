<?php

namespace App\Services\Cms\Event;

use App\Models\Event;

interface ICmsEventPageSyncService
{
    public function ensureDetailPageForEvent(Event $event, int $createdBy): void;

    public function deleteDetailPageForEvent(Event $event): void;
}
