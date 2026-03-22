<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Order\IOrderFulfillmentService;
use App\Services\Order\OrderFulfillmentService;
use App\ViewModels\Admin\Orders\TicketScanResultViewModel;
use App\ViewModels\Admin\Orders\TicketScannerPageViewModel;
use RuntimeException;

final class TicketScannerAdminController extends Controller
{
    public function __construct(private ?IOrderFulfillmentService $orderFulfillmentService = null)
    {
        $this->orderFulfillmentService = $this->orderFulfillmentService ?? OrderFulfillmentService::createDefault();
    }

    /**
     * Loads the empty admin ticket scanner page.
     */
    public function index(array $vars = []): void
    {
        $this->requireRole('admin', 'employee');
        $this->view('admin/orders/scanner', [
            'viewModel' => TicketScannerPageViewModel::fromResult(null),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    /**
     * Processes one scanned or pasted ticket code through the shared ticket scanner flow.
     */
    public function scan(array $vars = []): void
    {
        $this->requireRole('admin', 'employee');
        $employeeUserId = (int) ($_SESSION['user']['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $result = $this->orderFulfillmentService->scanTicket((string) ($_POST['ticket_code'] ?? ''), $employeeUserId);
            $this->view('admin/orders/scanner', [
                'viewModel' => TicketScannerPageViewModel::fromResult(TicketScanResultViewModel::fromResult($result)),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->view('admin/orders/scanner', [
                'viewModel' => TicketScannerPageViewModel::fromResult(null),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }
}