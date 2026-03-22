<?php

namespace App\Models;

final class Order
{
    public function __construct(
        public ?int $id = null,
        public int $userId = 0,
        public float $totalAmount = 0.0,
        public string $status = 'pending',
        public ?string $createdAt = null,
    ) {}

    /**
     * Maps one order row into the shared typed order model.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            userId: (int) ($row['user_id'] ?? 0),
            totalAmount: (float) ($row['total_amount'] ?? 0),
            status: (string) ($row['status'] ?? 'pending'),
            createdAt: isset($row['created_at']) ? (string) $row['created_at'] : null,
        );
    }
}
