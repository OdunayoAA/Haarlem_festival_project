<?php

namespace App\Repositories\TicketRecord;

use App\Models\Ticket;

interface ITicketRecordRepository
{
    /**
     * @param int[] $orderItemIds
     * @return array<int, Ticket[]>
     */
    public function findByOrderItemIdsGrouped(array $orderItemIds): array;

    public function findByTicketCode(string $ticketCode): ?Ticket;

    public function create(Ticket $ticket): int;

    public function markUsed(int $ticketId, int $employeeUserId): bool;
}