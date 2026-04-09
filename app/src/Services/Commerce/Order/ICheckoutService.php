<?php

namespace App\Services\Commerce\Order;

use App\Models\Commerce\Order\CheckoutOrder;
use App\Models\Commerce\Order\UserOrderDetail;

interface ICheckoutService
{
    public function getCheckout(int $userId): CheckoutOrder;

    public function getOrderDetail(int $userId, int $orderId): UserOrderDetail;
}
