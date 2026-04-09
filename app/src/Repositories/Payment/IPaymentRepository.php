<?php

namespace App\Repositories\Payment;

use App\Models\Database\Commerce\Payment;

interface IPaymentRepository
{
    // Loads every payment attempt for one order. //
    public function findByOrderId(int $orderId): array;

    public function findLatestByOrderId(int $orderId): ?Payment;

    public function findFirstByOrderId(int $orderId): ?Payment;

    // Loads the newest payment attempt for several orders. //
    public function findLatestByOrderIds(array $orderIds): array;

    public function create(Payment $payment): int;

    public function update(Payment $payment): bool;
}
