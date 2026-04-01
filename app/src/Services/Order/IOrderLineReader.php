<?php

namespace App\Services\Order;

use App\Models\OrderItem;

interface IOrderLineReader
{
    /**
     * @param OrderItem[] $orderItems
     * @return array<int, \App\Models\Order\OrderLine>
     */
    public function map(array $orderItems): array;
}