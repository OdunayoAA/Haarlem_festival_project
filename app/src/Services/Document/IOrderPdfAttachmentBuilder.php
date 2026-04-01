<?php

namespace App\Services\Document;

use App\Models\Mail\MailAttachment;
use App\Models\Order;
use App\Models\Order\OrderLine;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User\User;

interface IOrderPdfAttachmentBuilder
{
    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $lines, array $ticketsByOrderItem): array;
}