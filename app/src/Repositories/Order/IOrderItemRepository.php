<?php

namespace App\Repositories\Order;

use App\Models\Database\Commerce\OrderItem;

interface IOrderItemRepository
{
    /**
     * @return OrderItem[]
     */
    public function findByOrderId(int $orderId): array;

    /**
     * @param int[] $orderIds
     * @return array<int, OrderItem[]>
     */
    public function findByOrderIdsGrouped(array $orderIds): array;

    public function findById(int $id): ?OrderItem;

    public function findByOrderAndTicketPriceId(int $orderId, int $ticketPriceId): ?OrderItem;

    public function findByOrderAndFestivalPassId(int $orderId, int $festivalPassId): ?OrderItem;

    /**
     * @param int[] $ticketPriceIds
     */
    public function existsForTicketPriceIds(array $ticketPriceIds): bool;

    public function createOrderItem(OrderItem $orderItem): int;

    public function updateOrderItem(OrderItem $orderItem): bool;

    public function deleteOrderItemById(int $id): bool;

    public function deleteByOrderId(int $orderId): bool;
}
