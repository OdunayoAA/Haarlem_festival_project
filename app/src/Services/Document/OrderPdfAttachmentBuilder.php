<?php

namespace App\Services\Document;

use App\Models\Document\PdfTicketPage;
use App\Models\Mail\MailAttachment;
use App\Models\Order;
use App\Models\Order\OrderLine;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\User\User;

final class OrderPdfAttachmentBuilder implements IOrderPdfAttachmentBuilder
{
    public function __construct(
        private ISimplePdfDocumentBuilder $pdfDocumentBuilder = new SimplePdfDocumentBuilder(),
        private ITicketQrCodeBuilder $ticketQrCodeBuilder = new TicketQrCodeBuilder(),
    ) {}

    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    // This method builds the invoice and ticket attachments for one paid order email.
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $lines, array $ticketsByOrderItem): array
    {
        return [
            $this->invoiceAttachment($user, $order, $payment, $lines),
            $this->ticketsAttachment($user, $order, $lines, $ticketsByOrderItem),
        ];
    }

    /**
     * @param OrderLine[] $lines
     */
    // This method builds the invoice PDF attachment for one paid order.
    private function invoiceAttachment(User $user, Order $order, ?Payment $payment, array $lines): MailAttachment
    {
        return new MailAttachment(
            fileName: 'invoice-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $this->pdfDocumentBuilder->build('Haarlem Festival Invoice', $this->invoiceLines($user, $order, $payment, $lines)),
        );
    }

    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     */
    // This method builds the ticket PDF attachment with one QR ticket page per generated ticket.
    private function ticketsAttachment(User $user, Order $order, array $lines, array $ticketsByOrderItem): MailAttachment
    {
        $pages = $this->ticketPages($user, $order, $lines, $ticketsByOrderItem);
        $content = $pages === []
            ? $this->pdfDocumentBuilder->build('Haarlem Festival Tickets', ['No tickets were generated for this order.'])
            : $this->pdfDocumentBuilder->buildTicketPages('Haarlem Festival Tickets', $pages);

        return new MailAttachment(
            fileName: 'tickets-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $content,
        );
    }

    /**
     * @param OrderLine[] $lines
     * @return string[]
     */
    // This method collects the printable invoice lines with customer details, VAT, and payment details.
    private function invoiceLines(User $user, Order $order, ?Payment $payment, array $lines): array
    {
        $invoiceLines = [
            'Invoice number: ' . $this->invoiceNumber($order),
            'Invoice date: ' . $this->displayDate($payment?->createdAt ?? $order->createdAt),
            'Payment date: ' . $this->displayDate($payment?->createdAt),
            'Order date: ' . $this->displayDate($order->createdAt),
            'Customer: ' . $this->displayValue($user->name),
            'Email: ' . $this->displayValue($user->email),
            'Phone: ' . $this->displayValue($user->phone),
            'Address: ' . $this->displayValue($user->address),
            'Status: PAID',
            '',
            'Order lines:',
        ];

        foreach ($lines as $line) {
            $invoiceLines = array_merge($invoiceLines, $this->invoiceLineBlock($line));
        }

        return array_merge($invoiceLines, $this->invoiceTotalsBlock($lines, $order));
    }

    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return PdfTicketPage[]
     */
    // This method converts the stored tickets into printable QR ticket pages.
    private function ticketPages(User $user, Order $order, array $lines, array $ticketsByOrderItem): array
    {
        $pages = [];

        foreach ($lines as $line) {
            foreach ($ticketsByOrderItem[$line->orderItemId] ?? [] as $ticket) {
                $pages[] = new PdfTicketPage(
                    title: 'Ticket ' . $ticket->ticketCode,
                    lines: $this->ticketPageLines($user, $order, $line, $ticket),
                    qrCode: $this->ticketQrCodeBuilder->build($ticket->ticketCode),
                );
            }
        }

        return $pages;
    }

    // This method returns the printable invoice block for one order line.
    private function invoiceLineBlock(OrderLine $line): array
    {
        $vatRate = $this->vatRate($line);
        $subtotal = $this->subtotalExcludingVat($line->lineTotal, $vatRate);
        $vatAmount = $line->lineTotal - $subtotal;

        return [
            $line->eventTitle,
            'Item: ' . $line->lineTitle,
            'Details: ' . $this->displayValue($line->lineSubtitle),
            'Quantity: ' . $line->quantity . ' x EUR ' . number_format($line->unitPrice, 2),
            'Subtotal excl. VAT: EUR ' . number_format($subtotal, 2),
            'VAT ' . $this->vatLabel($vatRate) . ': EUR ' . number_format($vatAmount, 2),
            'Line total incl. VAT: EUR ' . number_format($line->lineTotal, 2),
            '',
        ];
    }

    /**
     * @param OrderLine[] $lines
     * @return string[]
     */
    // This method returns the printable totals block for the full invoice.
    private function invoiceTotalsBlock(array $lines, Order $order): array
    {
        $subtotal = 0.0;
        $vatTotal = 0.0;

        foreach ($lines as $line) {
            $lineSubtotal = $this->subtotalExcludingVat($line->lineTotal, $this->vatRate($line));
            $subtotal += $lineSubtotal;
            $vatTotal += $line->lineTotal - $lineSubtotal;
        }

        return [
            'Invoice summary:',
            'Subtotal excl. VAT: EUR ' . number_format($subtotal, 2),
            'VAT total: EUR ' . number_format($vatTotal, 2),
            'Order total incl. VAT: EUR ' . number_format($order->totalAmount, 2),
        ];
    }

    // This method returns the printable details for one ticket attachment page.
    private function ticketPageLines(User $user, Order $order, OrderLine $line, Ticket $ticket): array
    {
        return [
            'Customer: ' . $this->displayValue($user->name),
            'Email: ' . $this->displayValue($user->email),
            'Order number: ' . ($order->id ?? 0),
            'Event: ' . $line->eventTitle,
            'Ticket: ' . $line->lineTitle,
            'Details: ' . $this->displayValue($line->lineSubtitle),
            'Status: ' . strtoupper($ticket->status),
            'Present the QR code at the entrance.',
        ];
    }

    // This method returns the invoice number label for one stored order.
    private function invoiceNumber(Order $order): string
    {
        return 'INV-' . str_pad((string) ($order->id ?? 0), 6, '0', STR_PAD_LEFT);
    }

    // This method returns the VAT rate for one order line based on the event type.
    private function vatRate(OrderLine $line): float
    {
        return strtolower($line->eventType) === 'yummy' ? 0.21 : 0.09;
    }

    // This method calculates the subtotal without VAT from a VAT-inclusive amount.
    private function subtotalExcludingVat(float $grossAmount, float $vatRate): float
    {
        return round($grossAmount / (1 + $vatRate), 2);
    }

    // This method formats one VAT rate into the label style used on the invoice.
    private function vatLabel(float $vatRate): string
    {
        return (string) (int) round($vatRate * 100) . '%';
    }

    // This method formats one stored date value for the shared order document output.
    private function displayDate(?string $value): string
    {
        return $value !== null && $value !== '' ? (new \DateTimeImmutable($value))->format('d M Y H:i') : '-';
    }

    // This method formats one printable text value so null or empty content stays readable.
    private function displayValue(?string $value): string
    {
        $trimmedValue = trim((string) $value);
        return $trimmedValue !== '' ? $trimmedValue : '-';
    }
}
