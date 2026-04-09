<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderTicketReference;

final class OrderTicketReferenceViewModel
{
    public function __construct(
        public readonly string $ticketCode,
        public readonly string $statusLabel,
        public readonly string $ticketHref,
    ) {}

    /**
     * Maps one stored ticket reference into the order detail ticket row viewmodel.
     */
    public static function fromReference(OrderTicketReference $reference): self
    {
        return new self(
            ticketCode: $reference->ticketCode,
            statusLabel: strtoupper($reference->status),
            ticketHref: '/tickets/' . urlencode($reference->ticketCode),
        );
    }
}