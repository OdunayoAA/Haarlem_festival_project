<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Order\IOrderFulfillmentService;
use App\Services\Order\OrderFulfillmentService;
use App\ViewModels\Order\TicketPageViewModel;
use RuntimeException;

final class TicketController extends Controller
{
    public function __construct(private ?IOrderFulfillmentService $orderFulfillmentService = null)
    {
        $this->orderFulfillmentService = $this->orderFulfillmentService ?? OrderFulfillmentService::createDefault();
    }

    /**
     * Loads one logged-in user's generated ticket page.
     */
    public function detail(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $ticketCode = (string) ($vars['code'] ?? '');

        try {
            $this->view('orders/ticket', [
                'viewModel' => TicketPageViewModel::fromTicket($this->orderFulfillmentService->getUserTicket($userId, $ticketCode)),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/program', $exception->getMessage());
        }
    }
}