<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\TicketType;

interface ICmsEventSessionSyncService
{
    /**
     * @return CmsEventSessionFormInput[]
     */
    public function mapSessionsForEvent(int $eventId): array;

    /**
     * @param CmsEventSessionFormInput[] $requestedSessions
     */
    public function syncSessions(int $eventId, array $requestedSessions): void;

    /**
     * @return TicketType[]
     */
    public function getTicketTypes(): array;
}
