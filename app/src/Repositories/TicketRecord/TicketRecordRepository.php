<?php

namespace App\Repositories\TicketRecord;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\Ticket;

final class TicketRecordRepository extends BaseRepository implements ITicketRecordRepository
{
    private const SELECT_FIELDS = '
        id,
        order_item_id,
        user_id,
        session_id,
        festival_pass_id,
        ticket_code,
        qr_token_hash,
        status,
        scanned_at,
        scanned_by_user_id,
        created_at
    ';

    // Maps one ticket row into the shared typed ticket model. //
    private function hydrateTicketFromRow(array $ticketRow): Ticket
    {
        return Ticket::fromRow($ticketRow);
    }

    /**
     * @param int[] $orderItemIds
     * @return array<int, Ticket[]>
     */
    // Loads tickets grouped by order item for emails, programs, and admin detail views. //
    public function findByOrderItemIdsGrouped(array $orderItemIds): array
    {
        if ($orderItemIds === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM tickets
             WHERE order_item_id IN (' . $this->buildPlaceholders($orderItemIds) . ')
             ORDER BY order_item_id ASC, id ASC',
            $orderItemIds
        );

        $ticketsByOrderItemId = [];

        foreach ($rows as $row) {
            $ticket = $this->hydrateTicketFromRow($row);
            $ticketsByOrderItemId[$ticket->orderItemId][] = $ticket;
        }

        return $ticketsByOrderItemId;
    }

    // Loads one ticket by its public ticket code. //
    public function findByTicketCode(string $ticketCode): ?Ticket
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM tickets
             WHERE ticket_code = ?
             LIMIT 1',
            [$ticketCode]
        );

        return $row ? $this->hydrateTicketFromRow($row) : null;
    }

    // Creates one persisted ticket record. //
    public function create(Ticket $ticket): int
    {
        $this->exec(
            'INSERT INTO tickets (
                order_item_id,
                user_id,
                session_id,
                festival_pass_id,
                ticket_code,
                qr_token_hash,
                status,
                scanned_at,
                scanned_by_user_id
             ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $ticket->orderItemId,
                $ticket->userId,
                $ticket->sessionId,
                $ticket->festivalPassId,
                $ticket->ticketCode,
                $ticket->qrTokenHash,
                $ticket->status,
                $ticket->scannedAt,
                $ticket->scannedByUserId,
            ]
        );

        return $this->insertId();
    }

    // Marks one ticket as used by the scanning employee. //
    public function markUsed(int $ticketId, int $employeeUserId): bool
    {
        return $this->exec(
            "UPDATE tickets
             SET status = 'used', scanned_at = NOW(), scanned_by_user_id = ?
             WHERE id = ?",
            [$employeeUserId, $ticketId]
        );
    }
}
