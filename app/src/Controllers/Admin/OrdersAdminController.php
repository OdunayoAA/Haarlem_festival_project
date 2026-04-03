<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Order\AdminOrderExportSelection;
use App\Services\Order\AdminOrderService;
use App\Services\Order\IAdminOrderService;
use App\Services\Order\IOrderFulfillmentService;
use App\Services\Order\OrderFulfillmentService;
use App\ViewModels\Admin\Orders\OrderDetailViewModel;
use App\ViewModels\Admin\Orders\OrderIndexViewModel;
use RuntimeException;

final class OrdersAdminController extends Controller
{
    public static function createDefault(): self
    {
        return new self(
            AdminOrderService::createDefault(),
            OrderFulfillmentService::createDefault(),
        );
    }

    public function __construct(
        private IAdminOrderService $adminOrderService,
        private IOrderFulfillmentService $orderFulfillmentService,
    ) {}

    // GET: Loads the admin order library.
    public function showOrders(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $this->view('admin/orders/index', [
                'viewModel' => OrderIndexViewModel::fromSummaries($this->adminOrderService->getOrders()),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/orders/index', [
                'viewModel' => OrderIndexViewModel::fromSummaries([]),
            ]);
        }
    }

    // GET: Loads one order detail page for admin review and printing.
    public function showOrderDetails(array $vars = []): void
    {
        $this->requireAdmin();
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->view('admin/orders/detail', [
                'viewModel' => OrderDetailViewModel::fromDetail($this->adminOrderService->getOrderDetail($orderId)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/admin/orders', $exception->getMessage());
        }
    }

    // POST: Marks one pending order as paid so the shared fulfillment flow can generate tickets.
    public function markOrderAsPaid(array $vars = []): void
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
        } catch (RuntimeException $exception) {
            $this->fail('/admin/orders/' . $orderId, $exception->getMessage());
        }
    }

    // POST: Cancels one order and releases its reserved session seats.
    public function cancelOrder(array $vars = []): void
    {
        $this->requireAdmin();
        $orderId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $this->orderFulfillmentService->cancelOrder($orderId);
            $this->ok('/admin/orders/' . $orderId, 'Order cancelled and seats released.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/orders/' . $orderId, $exception->getMessage());
        }
    }

    // GET: Streams the admin order export in the selected format and column set.
    public function exportOrders(array $vars = []): void
    {
        $this->requireAdmin();

        try {
            $file = $this->adminOrderService->exportOrders(AdminOrderExportSelection::fromRequest($_GET));
            header('Content-Type: ' . $file->contentType);
            header('Content-Disposition: attachment; filename="' . $file->fileName . '"');
            echo $file->content;
            exit;
        } catch (RuntimeException $exception) {
            $this->fail('/admin/orders', $exception->getMessage());
        }
    }
}
