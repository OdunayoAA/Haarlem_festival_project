<?php

namespace App\Controllers\Payments;

use App\Exceptions\NotFoundException;
use App\Framework\Controller;
use App\Services\Document\ITicketQrCodeBuilder;
use App\Services\Document\TicketQrCodeBuilder;
use App\Services\Commerce\Order\IOrderFulfillmentService;
use App\Services\Commerce\Order\OrderFulfillmentService;
use App\ViewModels\Order\TicketPageViewModel;

final class TicketController extends Controller
{
    public static function createWithDefaultDependencies(): self
    {
        return new self(OrderFulfillmentService::createWithDefaultDependencies(), new TicketQrCodeBuilder());
    }

    public function __construct(
        private IOrderFulfillmentService $orderFulfillmentService,
        private ITicketQrCodeBuilder $ticketQrCodeBuilder,
    ) {}

    // Get: loads one generated ticket page and its QR code for the logged-in user. //
    public function detail(array $vars = []): void
    {
        $this->requireLogin();
        $userId = $this->sessionUserId();
        $ticketCode = (string) ($vars['code'] ?? '');

        try {
            $ticket = $this->orderFulfillmentService->getUserTicket($userId, $ticketCode);
            $qrSvg = $this->ticketQrCodeBuilder->buildQrCodeSvg($ticket->ticketCode);

            $this->view('orders/ticket', [
                'viewModel' => TicketPageViewModel::fromTicket($ticket, $qrSvg),
            ]);
        } catch (NotFoundException $exception) {
            $this->fail('/program', $exception->getMessage());
        }
    }
}

