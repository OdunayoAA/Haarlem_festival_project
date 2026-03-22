<?php

namespace App\ViewModels\Order;

use App\Models\Order\UserTicketDetail;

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
    ) {}

    /**
     * Maps one user ticket into the user ticket page viewmodel.
     */
    public static function fromTicket(UserTicketDetail $ticket): self
    {
        return new self(
            title: 'Ticket ' . $ticket->ticketCode,
            css: ['/css/styles.css'],
            ticketCode: $ticket->ticketCode,
            statusLabel: strtoupper($ticket->status),
            eventTitle: $ticket->eventTitle,
            eventHref: $ticket->eventHref,
            lineTitle: $ticket->lineTitle,
            lineSubtitle: $ticket->lineSubtitle,
            orderHref: '/orders/' . $ticket->orderId,
            scannedAtLabel: self::formatDate($ticket->scannedAt),
        );
    }

    /**
     * Formats the optional scanned timestamp for the ticket page.
     */
    private static function formatDate(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (new \DateTimeImmutable($value))->format('d M Y H:i');
    }
}