<?php

namespace App\Repositories\Payment;

use App\Models\Database\Commerce\Payment;

interface IPaymentRepository
{
    // Loads every payment attempt for one order. //
    public function findPaymentsByOrderId(int $orderId): array;

    public function findLatestByOrderId(int $orderId): ?Payment;

    public function findFirstByOrderId(int $orderId): ?Payment;

    // Loads the newest payment attempt for several orders. //
    public function findLatestByOrderIds(array $orderIds): array;

    public function createPayment(Payment $payment): int;

    public function updatePayment(Payment $payment): bool;
}

