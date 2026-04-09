<?php

namespace App\Repositories\Order;

use App\Models\Database\Commerce\Order;

interface IOrderRepository
{
    public function findById(int $id): ?Order;

    public function findActiveCartByUserId(int $userId): ?Order;

    // Loads every placed order for one user. //
    public function findByUserId(int $userId): array;

    // Loads every placed order for the admin library. //
    public function findAllOrders(): array;

    public function createOrder(Order $order): int;

    public function updateOrder(Order $order): bool;

    public function countActiveCartItemsByUserId(int $userId): int;
}
