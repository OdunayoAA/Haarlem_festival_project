<?php

namespace App\Repositories\Order;

use App\Models\Database\Commerce\OrderItem;

interface IOrderItemRepository
{
    /**
     * @return OrderItem[]
     */
    public function findOrderItemsByOrderId(int $orderId): array;

    /**
     * @param int[] $orderIds
     * @return array<int, OrderItem[]>
     */
    public function findOrderItemsGroupedByOrderId(array $orderIds): array;

    public function findOrderItemById(int $id): ?OrderItem;

    public function findByOrderAndTicketPriceId(int $orderId, int $ticketPriceId): ?OrderItem;

    public function findByOrderAndFestivalPassId(int $orderId, int $festivalPassId): ?OrderItem;

    /**
     * @param int[] $ticketPriceIds
     */
    public function hasOrderItemsForTicketPriceIds(array $ticketPriceIds): bool;

    public function createOrderItem(OrderItem $orderItem): int;

    public function updateOrderItem(OrderItem $orderItem): bool;

    public function deleteOrderItemById(int $id): bool;

    public function deleteByOrderId(int $orderId): bool;
}

