<?php

namespace App\Services\Admin\Order;

use App\Models\Admin\Order\AdminOrderDetail;
use App\Models\Admin\Order\AdminOrderExportFile;
use App\Models\Admin\Order\AdminOrderExportSelection;
use App\Models\Admin\Order\AdminOrderSummary;

interface IAdminOrderService
{
    /**
     * @return AdminOrderSummary[]
     */
    public function getOrderSummaries(): array;

    public function getOrderDetail(int $orderId): AdminOrderDetail;

    public function exportOrdersAsFile(AdminOrderExportSelection $selection): AdminOrderExportFile;
}
