<?php

namespace App\Mappers\Order;

use App\Models\Document\PdfTicketPage;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\OrderLine;
use App\Models\Database\Commerce\Ticket;
use App\Models\Database\User\User;

final class TicketPdfPageMapper
{
    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return PdfTicketPage[]
     */
    // Maps the paid order ticket data into printable PDF ticket pages. //
    public function mapOrderLinesToTicketPages(User $user, Order $order, array $lines, array $ticketsByOrderItem): array
    {
        $pages = [];

        foreach ($lines as $line) {
            foreach ($ticketsByOrderItem[$line->orderItemId] ?? [] as $ticket) {
                $pages[] = new PdfTicketPage(
                    title: 'Ticket ' . $ticket->ticketCode,
                    lines: $this->ticketLines($user, $order, $line, $ticket),
                    ticketCode: $ticket->ticketCode,
                );
            }
        }

        return $pages;
    }

    /**
     * @return string[]
     */
    // Builds the printable text lines for one ticket PDF page. //
    private function ticketLines(User $user, Order $order, OrderLine $line, Ticket $ticket): array
    {
        return [
            'Customer: ' . $this->normalizeDisplayValue($user->name),
            'Email: ' . $this->normalizeDisplayValue($user->email),
            'Order number: ' . ($order->id ?? 0),
            'Event: ' . $line->eventTitle,
            'Ticket: ' . $line->lineTitle,
            'Details: ' . $this->normalizeDisplayValue($line->lineSubtitle),
            'Status: ' . strtoupper($ticket->status),
            'Present this QR code at the entrance.',
        ];
    }

    // Formats one printable value for the ticket PDF. //
    private function normalizeDisplayValue(?string $value): string
    {
        $trimmedValue = trim((string) $value);
        return $trimmedValue !== '' ? $trimmedValue : '-';
    }
}

