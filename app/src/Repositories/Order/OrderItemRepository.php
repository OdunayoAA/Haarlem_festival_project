<?php

namespace App\Repositories\Order;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\OrderItem;

final class OrderItemRepository extends BaseRepository implements IOrderItemRepository
{
    private const SELECT_FIELDS = '
        id,
        order_id,
        ticket_price_id,
        festival_pass_id,
        quantity,
        unit_price,
        reservation_date,
        reservation_session AS session_id,
        adults,
        children,
        dietary
    ';

    /**
     * Maps one order-item row into the typed shared order-item model.
     */
    private function hydrateOrderItemFromRow(array $row): OrderItem
    {
        return OrderItem::fromRow($row);
    }

    /**
     * Loads every item inside one order.
     *
     * @return OrderItem[]
     */
    public function findOrderItemsByOrderId(int $orderId): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM order_items
             WHERE order_id = ?
             ORDER BY id ASC',
            [$orderId]
        );

        return array_map(
            fn(array $row): OrderItem => $this->hydrateOrderItemFromRow($row),
            $rows
        );
    }

    /**
     * Loads order items grouped by order id for program and admin views.
     *
     * @param int[] $orderIds
     * @return array<int, OrderItem[]>
     */
    public function findOrderItemsGroupedByOrderId(array $orderIds): array
    {
        if ($orderIds === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM order_items
             WHERE order_id IN (' . $this->buildPlaceholders($orderIds) . ')
             ORDER BY order_id ASC, id ASC',
            $orderIds
        );

        $grouped = [];

        foreach ($rows as $row) {
            $orderItem = $this->hydrateOrderItemFromRow($row);
            $grouped[$orderItem->orderId][] = $orderItem;
        }

        return $grouped;
    }

    /**
     * Loads one order item by its id.
     */
    public function findOrderItemById(int $id): ?OrderItem
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM order_items
             WHERE id = ?
             LIMIT 1',
            [$id]
        );

        return $row ? $this->hydrateOrderItemFromRow($row) : null;
    }

    /**
     * Loads one ticket-price line from one order.
     */
    public function findByOrderAndTicketPriceId(int $orderId, int $ticketPriceId): ?OrderItem
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM order_items
             WHERE order_id = ? AND ticket_price_id = ?
             LIMIT 1',
            [$orderId, $ticketPriceId]
        );

        return $row ? $this->hydrateOrderItemFromRow($row) : null;
    }

    /**
     * Loads one festival-pass line from one order.
     */
    public function findByOrderAndFestivalPassId(int $orderId, int $festivalPassId): ?OrderItem
    {
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM order_items
             WHERE order_id = ? AND festival_pass_id = ?
             LIMIT 1',
            [$orderId, $festivalPassId]
        );

        return $row ? $this->hydrateOrderItemFromRow($row) : null;
    }

    /**
     * @param int[] $ticketPriceIds
     */
    // Tells the CMS whether any sold order line still points at one of the selected ticket prices.
    public function hasOrderItemsForTicketPriceIds(array $ticketPriceIds): bool
    {
        if ($ticketPriceIds === []) {
            return false;
        }

        $row = $this->fetch(
            'SELECT 1
             FROM order_items
             WHERE ticket_price_id IN (' . $this->buildPlaceholders($ticketPriceIds) . ')
             LIMIT 1',
            $ticketPriceIds,
        );

        return $row !== null;
    }

    /**
     * Creates one order-item row.
     */
    public function createOrderItem(OrderItem $orderItem): int
    {
        $this->exec(
            'INSERT INTO order_items (order_id, ticket_price_id, festival_pass_id, quantity, unit_price, reservation_date, reservation_session, adults, children, dietary)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $orderItem->orderId,
                $orderItem->ticketPriceId,
                $orderItem->festivalPassId,
                $orderItem->quantity,
                $orderItem->unitPrice,
                $orderItem->reservationDate,
                $orderItem->sessionId,
                $orderItem->adults,
                $orderItem->children,
                $orderItem->dietary,
            ]
        );

        return $this->insertId();
    }

    /**
     * Updates one existing order-item row.
     */
    public function updateOrderItem(OrderItem $orderItem): bool
    {
        return $this->exec(
            'UPDATE order_items
             SET order_id = ?, ticket_price_id = ?, festival_pass_id = ?, quantity = ?, unit_price = ?, reservation_date = ?, reservation_session = ?, adults = ?, children = ?, dietary = ?
             WHERE id = ?',
            [
                $orderItem->orderId,
                $orderItem->ticketPriceId,
                $orderItem->festivalPassId,
                $orderItem->quantity,
                $orderItem->unitPrice,
                $orderItem->reservationDate,
                $orderItem->sessionId,
                $orderItem->adults,
                $orderItem->children,
                $orderItem->dietary,
                $orderItem->id,
            ]
        );
    }

    /**
     * Deletes one order-item row.
     */
    public function deleteOrderItemById(int $id): bool
    {
        return $this->exec('DELETE FROM order_items WHERE id = ?', [$id]);
    }

    /**
     * Deletes all lines for one order.
     */
    public function deleteByOrderId(int $orderId): bool
    {
        return $this->exec('DELETE FROM order_items WHERE order_id = ?', [$orderId]);
    }
}

