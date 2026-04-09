<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Admin\Order\AdminOrderSummary;

final class OrderIndexViewModel
{
    /**
     * @param OrderListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly int $totalOrders,
        public readonly int $paidOrders,
        public readonly string $paidAmountLabel,
        public readonly OrderExportFormViewModel $exportForm,
        public readonly string $title = 'Orders - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-dashboard.css',
    ) {}

    /**
     * Maps the admin order summaries into the order-library page viewmodel.
     *
     * @param AdminOrderSummary[] $summaries
     */
    public static function fromSummaries(array $summaries): self
    {
        $paidOrders = array_filter($summaries, static fn(AdminOrderSummary $summary): bool => $summary->status === 'paid');
        $paidAmount = array_reduce($paidOrders, static fn(float $carry, AdminOrderSummary $summary): float => $carry + $summary->totalAmount, 0.0);

        return new self(
            items: array_map(
                static fn(AdminOrderSummary $summary): OrderListItemViewModel => OrderListItemViewModel::fromSummary($summary),
                $summaries
            ),
            totalOrders: count($summaries),
            paidOrders: count($paidOrders),
            paidAmountLabel: 'EUR ' . number_format($paidAmount, 2),
            exportForm: OrderExportFormViewModel::createDefaultExportForm(),
        );
    }
}
