<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\UserTicketDetail;

final class TicketPageViewModel
{
    public function __construct(
        public readonly string $title,
        public readonly array $css,
        public readonly string $ticketCode,
        public readonly string $statusLabel,
        public readonly string $eventTitle,
        public readonly string $eventHref,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly string $orderHref,
        public readonly string $scannedAtLabel,
        public readonly string $qrSvg,
    ) {}

    // This method maps one user ticket into the shared ticket page viewmodel. //
    public static function fromTicket(UserTicketDetail $ticket, string $qrSvg): self
    {
        return new self(
            title: 'Ticket ' . $ticket->ticketCode,
            css: ['/css/orders/orders.css'],
            ticketCode: $ticket->ticketCode,
            statusLabel: strtoupper($ticket->status),
            eventTitle: $ticket->eventTitle,
            eventHref: $ticket->eventHref,
            lineTitle: $ticket->lineTitle,
            lineSubtitle: $ticket->lineSubtitle,
            orderHref: '/orders/' . $ticket->orderId,
            scannedAtLabel: self::formatDate($ticket->scannedAt),
            qrSvg: $qrSvg,
        );
    }

    // This method formats the optional scanned timestamp for the ticket page. //
    private static function formatDate(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (new \DateTimeImmutable($value))->format('d M Y H:i');
    }
}
