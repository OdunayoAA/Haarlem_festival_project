<?php

namespace App\Services\Commerce\Order;

use App\Models\Commerce\Order\PaymentCompletionResult;
use App\Models\Commerce\Order\TicketScanResult;
use App\Models\Commerce\Order\UserTicketDetail;

interface IOrderFulfillmentService
{
    public function completeOrderPayment(int $orderId, string $paymentMethod = 'manual'): PaymentCompletionResult;

    public function cancelOrder(int $orderId): void;

    public function getUserTicket(int $userId, string $ticketCode): UserTicketDetail;

    public function scanTicket(string $ticketCode, int $employeeUserId): TicketScanResult;
}