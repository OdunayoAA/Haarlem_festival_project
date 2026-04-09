<?php

namespace App\Models\Database\Commerce;

final class Ticket
{
    public function __construct(
        public ?int $id = null,
        public int $orderItemId = 0,
        public int $userId = 0,
        public ?int $sessionId = null,
        public ?int $festivalPassId = null,
        public string $ticketCode = '',
        public string $qrTokenHash = '',
        public string $status = 'valid',
        public ?string $scannedAt = null,
        public ?int $scannedByUserId = null,
        public ?string $createdAt = null,
    ) {}

    /**
     * Maps one ticket row into the shared typed ticket model.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            orderItemId: (int) ($row['order_item_id'] ?? 0),
            userId: (int) ($row['user_id'] ?? 0),
            sessionId: isset($row['session_id']) ? (int) $row['session_id'] : null,
            festivalPassId: isset($row['festival_pass_id']) ? (int) $row['festival_pass_id'] : null,
            ticketCode: (string) ($row['ticket_code'] ?? ''),
            qrTokenHash: (string) ($row['qr_token_hash'] ?? ''),
            status: (string) ($row['status'] ?? 'valid'),
            scannedAt: isset($row['scanned_at']) ? (string) $row['scanned_at'] : null,
            scannedByUserId: isset($row['scanned_by_user_id']) ? (int) $row['scanned_by_user_id'] : null,
            createdAt: isset($row['created_at']) ? (string) $row['created_at'] : null,
        );
    }
}
