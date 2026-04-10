<?php

namespace App\Services\Document;

use App\Mappers\Order\TicketPdfPageMapper;
use App\Models\Mail\MailAttachment;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\OrderLine;
use App\Models\Database\Commerce\Payment;
use App\Models\Database\Commerce\Ticket;
use App\Models\Database\User\User;

final class OrderPdfAttachmentBuilder implements IOrderPdfAttachmentBuilder
{
    public function __construct(
        private ITextPdfDocumentBuilder $textPdfDocumentBuilder = new TextPdfDocumentBuilder(),
        private ITicketPdfDocumentBuilder $ticketPdfDocumentBuilder = new TicketPdfDocumentBuilder(),
        private TicketPdfPageMapper $ticketPdfPageMapper = new TicketPdfPageMapper(),
    ) {}

    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    // This method builds the invoice and ticket attachments for one paid order email. //
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $lines, array $ticketsByOrderItem): array
    {
        return [
            $this->invoiceAttachment($user, $order, $payment, $lines),
            $this->ticketsAttachment($user, $order, $lines, $ticketsByOrderItem),
        ];
    }

    /** @param OrderLine[] $lines */
    // This method builds the invoice PDF attachment for one paid order. //
    private function invoiceAttachment(User $user, Order $order, ?Payment $payment, array $lines): MailAttachment
    {
        return new MailAttachment(
            fileName: 'invoice-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $this->textPdfDocumentBuilder->buildTextPdfDocument('Haarlem Festival Invoice', $this->invoiceLines($user, $order, $payment, $lines)),
        );
    }

    /**
     * @param OrderLine[] $lines
     * @param array<int, Ticket[]> $ticketsByOrderItem
     */
    // This method builds the ticket PDF attachment with one QR ticket page per generated ticket. //
    private function ticketsAttachment(User $user, Order $order, array $lines, array $ticketsByOrderItem): MailAttachment
    {
        $pages = $this->ticketPdfPageMapper->mapOrderLinesToTicketPages($user, $order, $lines, $ticketsByOrderItem);
        $content = $this->ticketPdfDocumentBuilder->buildTicketPdfDocument('Haarlem Festival Tickets', $pages);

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
    // This method collects the printable invoice lines with customer details, VAT, and payment details. //
    private function invoiceLines(User $user, Order $order, ?Payment $payment, array $lines): array
    {
        $invoiceLines = [
            'Invoice number: ' . $this->invoiceNumber($order),
            'Invoice date: ' . $this->displayDate($payment?->createdAt ?? $order->createdAt),
            'Payment date: ' . $this->displayDate($payment?->createdAt),
            'Order date: ' . $this->displayDate($order->createdAt),
            'Customer: ' . $this->normalizeDisplayValue($user->name),
            'Email: ' . $this->normalizeDisplayValue($user->email),
            'Phone: ' . $this->normalizeDisplayValue($user->phone),
            'Address: ' . $this->normalizeDisplayValue($user->address),
            'Status: PAID',
            '',
            'Order lines:',
        ];

        foreach ($lines as $line) {
            $invoiceLines = array_merge($invoiceLines, $this->invoiceLineBlock($line));
        }

        return array_merge($invoiceLines, $this->invoiceTotalsBlock($lines, $order));
    }

    // This method returns the printable invoice block for one order line. //
    private function invoiceLineBlock(OrderLine $line): array
    {
        $vatRate = $this->vatRate($line);
        $subtotal = $this->subtotalExcludingVat($line->lineTotal, $vatRate);
        $vatAmount = $line->lineTotal - $subtotal;

        return [
            $line->eventTitle,
            'Item: ' . $line->lineTitle,
            'Details: ' . $this->normalizeDisplayValue($line->lineSubtitle),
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
    // This method returns the printable totals block for the full invoice. //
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

    // This method returns the invoice number label for one stored order. //
    private function invoiceNumber(Order $order): string
    {
        return 'INV-' . str_pad((string) ($order->id ?? 0), 6, '0', STR_PAD_LEFT);
    }

    // This method returns the VAT rate for one order line based on the event type. //
    private function vatRate(OrderLine $line): float
    {
        return strtolower($line->eventType) === 'yummy' ? 0.21 : 0.09;
    }

    // This method calculates the subtotal without VAT from a VAT-inclusive amount. //
    private function subtotalExcludingVat(float $grossAmount, float $vatRate): float
    {
        return round($grossAmount / (1 + $vatRate), 2);
    }

    // This method formats one VAT rate into the label style used on the invoice. //
    private function vatLabel(float $vatRate): string
    {
        return (string) (int) round($vatRate * 100) . '%';
    }

    // This method formats one stored date value for the shared order document output. //
    private function displayDate(?string $value): string
    {
        return $value !== null && $value !== '' ? (new \DateTimeImmutable($value))->format('d M Y H:i') : '-';
    }

    // This method formats one printable text value so null or empty content stays readable. //
    private function normalizeDisplayValue(?string $value): string
    {
        $trimmedValue = trim((string) $value);
        return $trimmedValue !== '' ? $trimmedValue : '-';
    }
}

