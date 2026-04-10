<?php

namespace App\Repositories\Order;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\Order;

final class OrderRepository extends BaseRepository implements IOrderRepository
{
    private const SELECT_FIELDS = '
        id,
        user_id,
        total_amount,
        status,
        created_at
    ';

    // Maps one order row into the typed shared order model. //
    private function hydrateOrderFromRow(array $orderRow): Order
    {
        return Order::fromRow($orderRow);
    }

    // Loads one order by id. //
    public function findOrderById(int $orderId): ?Order
    {
        $orderRow = $this->fetch('SELECT ' . self::SELECT_FIELDS . ' FROM orders WHERE id = ? LIMIT 1', [$orderId]);
        return $orderRow ? $this->hydrateOrderFromRow($orderRow) : null;
    }

    // Loads the current editable cart order for one user. //
    public function findActiveCartByUserId(int $userId): ?Order
    {
        $row = $this->fetch(
            "SELECT " . self::SELECT_FIELDS . "
             FROM orders
             WHERE user_id = ?
               AND status = 'cart'
             ORDER BY id DESC
             LIMIT 1",
            [$userId]
        );

        return $row ? $this->hydrateOrderFromRow($row) : null;
    }

    // Loads every placed order for one user, newest first. //
    public function findOrdersByUserId(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM orders
             WHERE user_id = ?
               AND status <> ?
             ORDER BY created_at DESC, id DESC',
            [$userId, 'cart']
        );

        return array_map(fn(array $row): Order => $this->hydrateOrderFromRow($row), $rows);
    }

    // Loads every placed order for the admin order library. //
    public function findAllOrders(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM orders
             WHERE status <> ?
             ORDER BY created_at DESC, id DESC',
            ['cart']
        );

        return array_map(fn(array $row): Order => $this->hydrateOrderFromRow($row), $rows);
    }

    // Creates one order row. //
    public function createOrder(Order $order): int
    {
        $this->exec(
            'INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, ?)',
            [$order->userId, $order->totalAmount, $order->status]
        );

        return $this->insertId();
    }

    // Updates one existing order row. //
    public function updateOrder(Order $order): bool
    {
        return $this->exec(
            'UPDATE orders
             SET user_id = ?, total_amount = ?, status = ?
             WHERE id = ?',
            [$order->userId, $order->totalAmount, $order->status, $order->id]
        );
    }

    // Counts the visible cart quantity in the current editable cart order. //
    public function countActiveCartItemsByUserId(int $userId): int
    {
        $row = $this->fetch(
            "SELECT COALESCE(SUM(oi.quantity), 0) AS item_count
             FROM orders o
             LEFT JOIN order_items oi ON oi.order_id = o.id
             WHERE o.user_id = ?
               AND o.status = 'cart'
             GROUP BY o.id
             ORDER BY o.id DESC
             LIMIT 1",
            [$userId]
        );

        return (int) ($row['item_count'] ?? 0);
    }
}

