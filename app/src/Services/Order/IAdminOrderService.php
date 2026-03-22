<?php

namespace App\Services\Order;

use App\Models\Order\AdminOrderDetail;
use App\Models\Order\AdminOrderSummary;

interface IAdminOrderService
{
    /**
     * @return AdminOrderSummary[]
     */
    public function getOrders(): array;

    public function getOrderDetail(int $orderId): AdminOrderDetail;

    public function exportOrdersCsv(): string;
}