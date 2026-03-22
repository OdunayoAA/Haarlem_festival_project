<?php

namespace App\Services\Document;

use App\Models\Mail\MailAttachment;
use App\Models\Order;
use App\Models\Order\OrderLine;
use App\Models\Ticket;
use App\Models\User\User;

final class OrderPdfAttachmentBuilder
{
    public function __construct(private SimplePdfDocumentBuilder $pdfDocumentBuilder = new SimplePdfDocumentBuilder())
    {
    }

    /**
     * Builds the invoice and tickets PDF attachments for a paid order email.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    public function buildPaidOrderAttachments(User $user, Order $order, array $lines, array $ticketsByOrderItem): array
    {
        return [
            $this->invoiceAttachment($user, $order, $lines),
            $this->ticketsAttachment($user, $order, $lines, $ticketsByOrderItem),
        ];
    }

    /**
     * Builds the PDF invoice attachment for one paid order.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $lines
     */
    private function invoiceAttachment(User $user, Order $order, array $lines): MailAttachment
    {
        return new MailAttachment(
            fileName: 'invoice-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $this->pdfDocumentBuilder->build('Haarlem Festival Invoice', $this->invoiceLines($user, $order, $lines)),
        );
    }

    /**
     * Builds the PDF ticket attachment for one paid order.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     */
    private function ticketsAttachment(User $user, Order $order, array $lines, array $ticketsByOrderItem): MailAttachment
    {
        return new MailAttachment(
            fileName: 'tickets-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $this->pdfDocumentBuilder->build('Haarlem Festival Tickets', $this->ticketLines($user, $order, $lines, $ticketsByOrderItem)),
        );
    }

    /**
     * Collects the printable invoice lines for one paid order.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $lines
     * @return string[]
     */
    private function invoiceLines(User $user, Order $order, array $lines): array
    {
        $invoiceLines = [
            'Invoice for order #' . ($order->id ?? 0),
            'Customer: ' . $user->name,
            'Email: ' . $user->email,
            'Order date: ' . $this->formatDate($order->createdAt),
            'Status: PAID',
            'Total amount: EUR ' . number_format($order->totalAmount, 2),
            '',
            'Order lines:',
        ];

        foreach ($lines as $line) {
            $invoiceLines[] = $line->eventTitle;
            $invoiceLines[] = 'Item: ' . $line->lineTitle;
            $invoiceLines[] = 'Details: ' . $line->lineSubtitle;
            $invoiceLines[] = 'Quantity: ' . $line->quantity . ' x EUR ' . number_format($line->unitPrice, 2);
            $invoiceLines[] = 'Line total: EUR ' . number_format($line->lineTotal, 2);
            $invoiceLines[] = '';
        }

        return $invoiceLines;
    }

    /**
     * Collects the printable ticket lines for one paid order.
     * Uses no mapper dependencies.
     *
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return string[]
     */
    private function ticketLines(User $user, Order $order, array $lines, array $ticketsByOrderItem): array
    {
        $ticketLines = [
            'Tickets for order #' . ($order->id ?? 0),
            'Customer: ' . $user->name,
            'Email: ' . $user->email,
            'Generated: ' . $this->formatDate((new \DateTimeImmutable())->format('Y-m-d H:i:s')),
            '',
        ];

        foreach ($lines as $line) {
            foreach ($ticketsByOrderItem[$line->orderItemId] ?? [] as $ticket) {
                $ticketLines[] = 'Ticket code: ' . $ticket->ticketCode;
                $ticketLines[] = 'Event: ' . $line->eventTitle;
                $ticketLines[] = 'Item: ' . $line->lineTitle;
                $ticketLines[] = 'Details: ' . $line->lineSubtitle;
                $ticketLines[] = 'Status: ' . strtoupper($ticket->status);
                $ticketLines[] = '';
            }
        }

        if (count($ticketLines) === 5) {
            $ticketLines[] = 'No tickets were generated for this order.';
        }

        return $ticketLines;
    }

    /**
     * Formats one stored timestamp into the shared order document label style.
     * Uses no mapper dependencies.
     */
    private function formatDate(?string $value): string
    {
        return $value !== null && $value !== '' ? (new \DateTimeImmutable($value))->format('d M Y H:i') : '';
    }
}
