<?php

namespace App\Models\Admin\Order;

final class AdminOrderExportRow
{
    public function __construct(
        public readonly string $orderId,
        public readonly string $invoiceNumber,
        public readonly string $invoiceDate,
        public readonly string $orderDate,
        public readonly string $customerName,
        public readonly string $customerEmail,
        public readonly string $customerPhone,
        public readonly string $customerAddress,
        public readonly string $status,
        public readonly string $paymentMethod,
        public readonly string $paymentStatus,
        public readonly string $paymentDate,
        public readonly string $paidAmount,
        public readonly string $itemTitle,
        public readonly string $itemDetails,
        public readonly string $quantity,
        public readonly string $subtotalExVat,
        public readonly string $vatRate,
        public readonly string $vatAmount,
        public readonly string $lineTotal,
        public readonly string $orderTotal,
    ) {}
}
