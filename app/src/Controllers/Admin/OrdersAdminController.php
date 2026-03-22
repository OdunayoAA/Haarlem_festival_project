<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Order\AdminOrderService;
use App\Services\Order\IAdminOrderService;
use App\Services\Order\IOrderFulfillmentService;
use App\Services\Order\OrderFulfillmentService;
use App\ViewModels\Admin\Orders\OrderDetailViewModel;
use App\ViewModels\Admin\Orders\OrderIndexViewModel;
use RuntimeException;

final class OrdersAdminController extends Controller
{
    public function __construct(
        private ?IAdminOrderService $adminOrderService = null,
        private ?IOrderFulfillmentService $orderFulfillmentService = null,
    ) {
        $this->adminOrderService = $this->adminOrderService ?? AdminOrderService::createDefault();
        $this->orderFulfillmentService = $this->orderFulfillmentService ?? OrderFulfillmentService::createDefault();
    }

    /**
     * Loads the admin order library.
     */
    public function index(array $vars = []): void
    {
        $this->requireRole('admin');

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

    /**
     * Loads one order detail page for admin review and printing.
     */
    public function detail(array $vars = []): void
    {
        $this->requireRole('admin');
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

    /**
     * Marks one pending order as paid so the shared fulfillment flow can generate tickets.
     */
    public function markPaid(array $vars = []): void
    {
        $this->requireRole('admin');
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

    /**
     * Streams the admin order export as CSV.
     */
    public function exportCsv(array $vars = []): void
    {
        $this->requireRole('admin');

        try {
            $csv = $this->adminOrderService->exportOrdersCsv();
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="orders-export.csv"');
            echo $csv;
            exit;
        } catch (RuntimeException $exception) {
            $this->fail('/admin/orders', $exception->getMessage());
        }
    }
}