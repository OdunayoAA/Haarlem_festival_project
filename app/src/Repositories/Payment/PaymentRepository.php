<?php

namespace App\Repositories\Payment;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\Payment;

final class PaymentRepository extends BaseRepository implements IPaymentRepository
{
    private const SELECT_FIELDS = '
        id,
        order_id,
        payment_method,
        amount,
        status,
        created_at
    ';

    // Maps one payment row into the shared typed payment model. //
    private function hydratePaymentFromRow(array $row): Payment
    {
        return Payment::fromRow($row);
    }

    // Loads every payment attempt for one order. //
    public function findPaymentsByOrderId(int $orderId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM payments
             WHERE order_id = ?
             ORDER BY created_at DESC, id DESC',
            [$orderId]
        );

        return array_map(fn(array $row): Payment => $this->hydratePaymentFromRow($row), $rows);
    }

    // Loads the newest payment attempt for one order. //
    public function findLatestByOrderId(int $orderId): ?Payment
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM payments
             WHERE order_id = ?
             ORDER BY created_at DESC, id DESC
             LIMIT 1',
            [$orderId]
        );

        return $row ? $this->hydratePaymentFromRow($row) : null;
    }

    // Loads the first payment attempt for one order. //
    public function findFirstByOrderId(int $orderId): ?Payment
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM payments
             WHERE order_id = ?
             ORDER BY created_at ASC, id ASC
             LIMIT 1',
            [$orderId]
        );

        return $row ? $this->hydratePaymentFromRow($row) : null;
    }

    // Loads the newest payment attempt for several orders. //
    public function findLatestByOrderIds(array $orderIds): array
    {
        if ($orderIds === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM payments
             WHERE order_id IN (' . $this->buildPlaceholders($orderIds) . ')
             ORDER BY order_id ASC, created_at DESC, id DESC',
            $orderIds
        );

        $payments = [];

        foreach ($rows as $row) {
            $payment = $this->hydratePaymentFromRow($row);

            if (!isset($payments[$payment->orderId])) {
                $payments[$payment->orderId] = $payment;
            }
        }

        return $payments;
    }

    // Creates one payment attempt. //
    public function createPayment(Payment $payment): int
    {
        $this->exec(
            'INSERT INTO payments (order_id, payment_method, amount, status)
             VALUES (?, ?, ?, ?)',
            [$payment->orderId, $payment->paymentMethod, $payment->amount, $payment->status]
        );

        return $this->insertId();
    }

    // Updates one existing payment attempt. //
    public function updatePayment(Payment $payment): bool
    {
        return $this->exec(
            'UPDATE payments
             SET order_id = ?, payment_method = ?, amount = ?, status = ?
             WHERE id = ?',
            [$payment->orderId, $payment->paymentMethod, $payment->amount, $payment->status, $payment->id]
        );
    }
}

