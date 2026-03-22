<?php

namespace App\Repositories\Payment;

use App\Models\Payment;

interface IPaymentRepository
{
    /**
     * @return Payment[]
     */
    public function findByOrderId(int $orderId): array;

    public function findLatestByOrderId(int $orderId): ?Payment;

    /**
     * @param int[] $orderIds
     * @return array<int, Payment>
     */
    public function findLatestByOrderIds(array $orderIds): array;

    public function create(Payment $payment): int;

    public function update(Payment $payment): bool;
}