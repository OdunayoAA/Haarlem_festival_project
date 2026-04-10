<?php

namespace App\Services\Document;

use App\Models\Mail\MailAttachment;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\OrderLine;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\Commerce\Ticket;
use App\Models\Database\User\User;

interface IOrderPdfAttachmentBuilder
{
    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $lines, array $ticketsByOrderItem): array;
}
