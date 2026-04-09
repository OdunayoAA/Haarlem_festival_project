<?php

namespace App\Controllers\Admin;

use App\Exceptions\ConflictException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Framework\Controller;
use App\Models\Admin\Order\AdminOrderExportSelection;
use App\Services\Admin\Order\AdminOrderService;
use App\Services\Admin\Order\IAdminOrderService;
use App\Services\Commerce\Order\IOrderFulfillmentService;
use App\Services\Commerce\Order\OrderFulfillmentService;
use App\ViewModels\Admin\Orders\OrderDetailViewModel;
use App\ViewModels\Admin\Orders\OrderIndexViewModel;

final class OrdersAdminController extends Controller
{
    // Builds the default admin-order controller dependencies. //
    public static function createWithDefaultDependencies(): self
    {
        return new self(
            AdminOrderService::createWithDefaultDependencies(),
            OrderFulfillmentService::createWithDefaultDependencies(),
        );
    }

    // Stores the shared admin-order service dependencies. //
    public function __construct(
        private IAdminOrderService $adminOrderService,
        private IOrderFulfillmentService $orderFulfillmentService,
    ) {}

    // Get: loads the admin order library. //
    public function showOrderList(array $vars = []): void
    {
        $this->requireAdmin();

        $this->view('admin/orders/index', [
            'viewModel' => OrderIndexViewModel::fromSummaries($this->adminOrderService->getOrderSummaries()),
        ]);
    }

    // Get: loads one order detail page for admin review and printing. //
    public function showOrderDetail(array $vars = []): void
    {
        $this->requireAdmin();
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->view('admin/orders/detail', [
                'viewModel' => OrderDetailViewModel::fromDetail($this->adminOrderService->getOrderDetail($orderId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (NotFoundException $exception) {
            $this->fail('/admin/orders', $exception->getMessage());
        }
    }

    // Post: marks one pending order as paid so the shared fulfillment flow can generate tickets. //
    public function markPaidOrder(array $vars = []): void
    {
        $this->requireAdmin();
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $result = $this->orderFulfillmentService->completeOrderPayment($orderId, 'admin_manual');
            $message = $result->emailSent
                ? 'Order marked as paid and ticket email sent.'
                : 'Order marked as paid. Ticket email could not be sent.';
            $this->ok('/admin/orders/' . $orderId, $message);
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/orders/' . $orderId, $exception->getMessage());
        }
    }

    // Post: cancels one order and releases its reserved session seats. //
    public function cancelOrder(array $vars = []): void
    {
        $this->requireAdmin();
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderFulfillmentService->cancelOrder($orderId);
            $this->ok('/admin/orders/' . $orderId, 'Order cancelled and seats released.');
        } catch (NotFoundException|ConflictException|ForbiddenException $exception) {
            $this->fail('/admin/orders/' . $orderId, $exception->getMessage());
        }
    }

    // Get: streams the admin order export in the selected format and column set. //
    public function downloadOrderExport(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $file = $this->adminOrderService->exportOrdersAsFile(AdminOrderExportSelection::fromRequest($_GET));
            header('Content-Type: ' . $file->contentType);
            header('Content-Disposition: attachment; filename="' . $file->fileName . '"');
            echo $file->content;
            exit;
        } catch (ValidationException $exception) {
            $this->fail('/admin/orders', $exception->getMessage());
        }
    }
}
