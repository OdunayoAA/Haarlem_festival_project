<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\UserOrder;

final class ProgramPageViewModel
{
    /** @param UserOrderViewModel[] $orders */
    public function __construct(
        public readonly array $orders,
        public readonly string $title = 'My Program - Haarlem Festival',
        public readonly string $css = '/css/orders/orders.css',
    ) {}

    /** @param UserOrder[] $orders */
    // Maps the typed user orders into the personal program page viewmodel. //
    public static function fromOrders(array $orders): self
    {
        return new self(
            orders: array_map(
                static fn(UserOrder $order): UserOrderViewModel => UserOrderViewModel::fromOrder($order),
                $orders
            ),
        );
    }
}
