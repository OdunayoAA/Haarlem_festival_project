<?php

namespace App\Services\Order;

use App\Models\Order\PaymentCompletionResult;
use App\Models\Order\TicketScanResult;
use App\Models\Order\UserTicketDetail;

interface IOrderFulfillmentService
{
    public function completeOrderPayment(int $orderId, string $paymentMethod = 'manual'): PaymentCompletionResult;

    public function cancelOrder(int $orderId): void;

    public function getUserTicket(int $userId, string $ticketCode): UserTicketDetail;

    public function scanTicket(string $ticketCode, int $employeeUserId): TicketScanResult;
}