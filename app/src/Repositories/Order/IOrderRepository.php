<?php

namespace App\Repositories\Order;

use App\Models\Order;

interface IOrderRepository
{
    public function findById(int $id): ?Order;

    public function findActiveCartByUserId(int $userId): ?Order;

    /**
     * @return Order[]
     */
    public function findByUserId(int $userId): array;

    /**
     * @return Order[]
     */
    public function findAll(): array;

    public function create(Order $order): int;

    public function update(Order $order): bool;

    public function touchCreatedAt(int $orderId): bool;

    public function countActiveCartItemsByUserId(int $userId): int;

    /**
     * @return Order[]
     */
    public function findExpiredPendingOrders(string $beforeCreatedAt): array;
}