<?php

namespace App\Services\Document;

use App\Models\Mail\MailAttachment;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\PurchasedItem;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\Commerce\Ticket;
use App\Models\Database\User\User;

interface IOrderPdfAttachmentBuilder
{
    /**
     * @param PurchasedItem[] $purchasedItems
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $purchasedItems, array $ticketsByOrderItem): array;
}
