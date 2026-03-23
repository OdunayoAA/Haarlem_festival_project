<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Services\Document\TicketQrCodeBuilder;
use App\Services\Order\IOrderFulfillmentService;
use App\Services\Order\OrderFulfillmentService;
use App\ViewModels\Order\TicketPageViewModel;
use RuntimeException;

final class TicketController extends Controller
{
    public function __construct(
        private ?IOrderFulfillmentService $orderFulfillmentService = null,
        private ?TicketQrCodeBuilder $ticketQrCodeBuilder = null,
    ) {
        $this->orderFulfillmentService = $this->orderFulfillmentService ?? OrderFulfillmentService::createDefault();
        $this->ticketQrCodeBuilder = $this->ticketQrCodeBuilder ?? new TicketQrCodeBuilder();
    }

    // This method loads one logged-in user's generated ticket page and its QR code.
    public function detail(array $vars = []): void
    {
        $this->requireLogin();
        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $ticketCode = (string) ($vars['code'] ?? '');

        try {
            $ticket = $this->orderFulfillmentService->getUserTicket($userId, $ticketCode);
            $qrSvg = $this->ticketQrCodeBuilder->svg($this->ticketQrCodeBuilder->build($ticket->ticketCode));

            $this->view('orders/ticket', [
                'viewModel' => TicketPageViewModel::fromTicket($ticket, $qrSvg),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/program', $exception->getMessage());
        }
    }
}
