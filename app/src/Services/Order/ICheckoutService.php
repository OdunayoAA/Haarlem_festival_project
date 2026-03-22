<?php

namespace App\Services\Order;

use App\Models\Order\CheckoutOrder;
use App\Models\Order\OrderPlacementResult;
use App\Models\Order\UserOrderDetail;

interface ICheckoutService
{
    public function getCheckout(int $userId): CheckoutOrder;

    public function placeOrderForLaterPayment(int $userId): OrderPlacementResult;

    public function getOrderDetail(int $userId, int $orderId): UserOrderDetail;
}