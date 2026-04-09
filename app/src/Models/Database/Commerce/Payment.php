<?php

namespace App\Models\Database\Commerce;

final class Payment
{
    public function __construct(
        public ?int $id = null,
        public int $orderId = 0,
        public ?string $paymentMethod = null,
        public float $amount = 0.0,
        public string $status = 'pending',
        public ?string $createdAt = null,
    ) {}

    /**
     * Maps one payment row into the shared typed payment model.
     */
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            orderId: (int) ($row['order_id'] ?? 0),
            paymentMethod: isset($row['payment_method']) ? (string) $row['payment_method'] : null,
            amount: (float) ($row['amount'] ?? 0),
            status: (string) ($row['status'] ?? 'pending'),
            createdAt: isset($row['created_at']) ? (string) $row['created_at'] : null,
        );
    }
}
