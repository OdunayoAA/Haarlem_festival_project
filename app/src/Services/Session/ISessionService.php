<?php

namespace App\Services\Session;

use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketType;

interface ISessionService
{
    /**
     * @return Session[] empty stub (details repository removed)
     */
    public function findByEventIdWithLocation(int $eventId): array;

    /**
     * @return Session[] empty stub (details repository removed)
     */
    public function findByEventIdWithLocationAndHall(int $eventId): array;

    /**
     * @param int[] $eventIds
     * @return array<int, Session[]>
     */
    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array;

    public function create(Session $session): int;

    public function update(Session $session): bool;

    public function delete(int $id): bool;

    public function deleteByEventId(int $eventId): bool;

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    public function findJazzSessions(int $eventId, array $ticketTypes): array;

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    public function findStorySessions(int $eventId, array $ticketTypes): array;

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    public function findYummySessions(int $eventId, array $ticketTypes): array;

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    public function findHistorySessions(int $eventId, array $ticketTypes): array;

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    public function findDanceSessions(int $eventId, array $ticketTypes): array;

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    public function saveJazzSessions(int $eventId, array $sessions): void;

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    public function saveStorySessions(int $eventId, array $sessions): void;

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    public function saveYummySessions(int $eventId, array $sessions): void;

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    public function saveHistorySessions(int $eventId, array $sessions): void;

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    public function saveDanceSessions(int $eventId, array $sessions): void;
}
