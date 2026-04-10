<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Commerce\Order\IOrderFulfillmentService;
use App\Services\Commerce\Order\OrderFulfillmentService;
use App\ViewModels\Admin\Orders\TicketScanResultViewModel;
use App\ViewModels\Admin\Orders\TicketScannerPageViewModel;

final class TicketScannerAdminController extends Controller
{
    public static function createWithDefaultDependencies(): self
    {
        return new self(OrderFulfillmentService::createWithDefaultDependencies());
    }

    public function __construct(private IOrderFulfillmentService $orderFulfillmentService) {}

    // GET: Loads the empty admin ticket scanner page. //
    public function showTicketScanner(array $vars = []): void
    {
        $this->requireAdminOrEmployee();
        $this->view('admin/orders/scanner', [
            'viewModel' => TicketScannerPageViewModel::fromResult(null),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // POST: Processes one scanned or pasted ticket code through the shared ticket scanner flow. //
    public function scanTicket(array $vars = []): void
    {
        $this->requireAdminOrEmployee();
        $employeeUserId = $this->sessionUserId();
        $this->requireCsrfToken();
        $result = $this->orderFulfillmentService->scanTicket((string) ($_POST['ticket_code'] ?? ''), $employeeUserId);

        $this->view('admin/orders/scanner', [
            'viewModel' => TicketScannerPageViewModel::fromResult(TicketScanResultViewModel::fromResult($result)),
            'csrfToken' => $this->csrfToken(),
        ]);
    }
}
