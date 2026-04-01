<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\TicketType;

interface ICmsEventSessionSyncService
{
    /**
     * @return CmsEventSessionFormInput[]
     */
    public function mapSessionsForEvent(int $eventId): array;

    /**
     * @return CmsEventPassFormInput[]
     */
    public function mapPassesForEventType(int $eventTypeId): array;

    /**
     * @param CmsEventSessionFormInput[] $requestedSessions
     */
    public function syncSessions(int $eventId, array $requestedSessions): void;

    /**
     * @param CmsEventPassFormInput[] $requestedPasses
     */
    public function syncPasses(int $eventTypeId, array $requestedPasses): void;

    /**
     * @return TicketType[]
     */
    public function getTicketTypes(): array;
}
