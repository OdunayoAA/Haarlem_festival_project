<?php

namespace App\Repositories\Order;

use App\Framework\BaseRepository;
use App\Models\Order;

final class OrderRepository extends BaseRepository implements IOrderRepository
{
    private const SELECT_FIELDS = '
        id,
        user_id,
        total_amount,
        status,
        created_at
    ';

    /**
     * Maps one order row into the typed shared order model.
     */
    private function mapRowToOrder(array $row): Order
    {
        return Order::fromRow($row);
    }

    /**
     * Loads one order by id.
     */
    public function findById(int $id): ?Order
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM orders WHERE id = ? LIMIT 1',
            [$id]
        );

        return $row ? $this->mapRowToOrder($row) : null;
    }

    /**
     * Loads the current editable cart order for one user.
     * Excludes already-checked-out pending orders that already have payment rows.
     */
    public function findActiveCartByUserId(int $userId): ?Order
    {
        $row = $this->fetch(
            "SELECT " . self::SELECT_FIELDS . "
             FROM orders o
             WHERE o.user_id = ?
               AND o.status = 'pending'
               AND NOT EXISTS (
                   SELECT 1
                   FROM payments p
                   WHERE p.order_id = o.id
               )
             ORDER BY o.id DESC
             LIMIT 1",
            [$userId]
        );

        return $row ? $this->mapRowToOrder($row) : null;
    }

    /**
     * Loads every order for one user, newest first.
     *
     * @return Order[]
     */
    public function findByUserId(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM orders
             WHERE user_id = ?
             ORDER BY created_at DESC, id DESC',
            [$userId]
        );

        return array_map(
            fn(array $row): Order => $this->mapRowToOrder($row),
            $rows
        );
    }

    /**
     * Loads every order for the admin order library.
     *
     * @return Order[]
     */
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM orders
             ORDER BY created_at DESC, id DESC'
        );

        return array_map(
            fn(array $row): Order => $this->mapRowToOrder($row),
            $rows
        );
    }

    /**
     * Creates one order row.
     */
    public function create(Order $order): int
    {
        $this->exec(
            'INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)',
            [$order->userId, $order->totalAmount, $order->status]
        );

        return $this->insertId();
    }

    /**
     * Updates one existing order row.
     */
    public function update(Order $order): bool
    {
        return $this->exec(
            'UPDATE orders
             SET user_id = ?, total_amount = ?, status = ?
             WHERE id = ?',
            [$order->userId, $order->totalAmount, $order->status, $order->id]
        );
    }

    /**
     * Stamps the order creation timestamp to the current moment when checkout starts.
     */
    public function touchCreatedAt(int $orderId): bool
    {
        return $this->exec('UPDATE orders SET created_at = NOW() WHERE id = ?', [$orderId]);
    }

    /**
     * Counts the visible cart quantity in the current editable cart order.
     */
    public function countActiveCartItemsByUserId(int $userId): int
    {
        $row = $this->fetch(
            "SELECT COALESCE(SUM(oi.quantity), 0) AS item_count
             FROM orders o
             LEFT JOIN order_items oi ON oi.order_id = o.id
             WHERE o.user_id = ?
               AND o.status = 'pending'
               AND NOT EXISTS (
                   SELECT 1
                   FROM payments p
                   WHERE p.order_id = o.id
               )
             GROUP BY o.id
             ORDER BY o.id DESC
             LIMIT 1",
            [$userId]
        );

        return (int) ($row['item_count'] ?? 0);
    }

    /**
     * Loads pending unpaid orders that have passed the 24-hour payment window.
     *
     * @return Order[]
     */
    public function findExpiredPendingOrders(string $beforeCreatedAt): array
    {
        $rows = $this->fetchAll(
            "SELECT " . self::SELECT_FIELDS . "
             FROM orders o
             WHERE o.status = 'pending'
               AND o.created_at < ?
               AND EXISTS (
                   SELECT 1
                   FROM payments p
                   WHERE p.order_id = o.id
               )
               AND NOT EXISTS (
                   SELECT 1
                   FROM payments p2
                   WHERE p2.order_id = o.id
                     AND p2.status = 'successful'
               )
             ORDER BY o.created_at ASC, o.id ASC",
            [$beforeCreatedAt]
        );

        return array_map(
            fn(array $row): Order => $this->mapRowToOrder($row),
            $rows
        );
    }
}