<?php

namespace App\Services\Document;

use App\Mappers\Order\TicketPdfPageMapper;
use App\Models\Mail\MailAttachment;
use App\Models\Database\Commerce\Order;
use App\Models\Commerce\Order\PurchasedItem;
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
     * @param PurchasedItem[] $purchasedItems
     * @param array<int, Ticket[]> $ticketsByOrderItem
     * @return MailAttachment[]
     */
    // This method builds the invoice and ticket attachments for one paid order email. //
    public function buildPaidOrderAttachments(User $user, Order $order, ?Payment $payment, array $purchasedItems, array $ticketsByOrderItem): array
    {
        return [
            $this->invoiceAttachment($user, $order, $payment, $purchasedItems),
            $this->ticketsAttachment($user, $order, $purchasedItems, $ticketsByOrderItem),
        ];
    }

    /** @param PurchasedItem[] $purchasedItems */
    // This method builds the invoice PDF attachment for one paid order. //
    private function invoiceAttachment(User $user, Order $order, ?Payment $payment, array $purchasedItems): MailAttachment
    {
        return new MailAttachment(
            fileName: 'invoice-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $this->textPdfDocumentBuilder->buildTextPdfDocument('Haarlem Festival Invoice', $this->invoiceLines($user, $order, $payment, $purchasedItems)),
        );
    }

    /**
     * @param PurchasedItem[] $purchasedItems
     * @param array<int, Ticket[]> $ticketsByOrderItem
     */
    // This method builds the ticket PDF attachment with one QR ticket page per generated ticket. //
    private function ticketsAttachment(User $user, Order $order, array $purchasedItems, array $ticketsByOrderItem): MailAttachment
    {
        $pages = $this->ticketPdfPageMapper->mapPurchasedItemsToTicketPages($user, $order, $purchasedItems, $ticketsByOrderItem);
        $content = $this->ticketPdfDocumentBuilder->buildTicketPdfDocument('Haarlem Festival Tickets', $pages);

        return new MailAttachment(
            fileName: 'tickets-order-' . ($order->id ?? 0) . '.pdf',
            mimeType: 'application/pdf',
            content: $content,
        );
    }

    /**
     * @param PurchasedItem[] $purchasedItems
     * @return string[]
     */
    // This method collects the printable invoice lines with customer details, VAT, and payment details. //
    private function invoiceLines(User $user, Order $order, ?Payment $payment, array $purchasedItems): array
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
            'Purchased items:',
        ];

        foreach ($purchasedItems as $item) {
            $invoiceLines = array_merge($invoiceLines, $this->invoiceItemBlock($item));
        }

        return array_merge($invoiceLines, $this->invoiceTotalsBlock($purchasedItems, $order));
    }

    // This method returns the printable invoice block for one purchased item. //
    private function invoiceItemBlock(PurchasedItem $item): array
    {
        $vatRate = $this->vatRate($item);
        $subtotal = $this->subtotalExcludingVat($item->lineTotal, $vatRate);
        $vatAmount = $item->lineTotal - $subtotal;

        return [
            $item->eventTitle,
            'Item: ' . $item->lineTitle,
            'Details: ' . $this->normalizeDisplayValue($item->lineSubtitle),
            'Quantity: ' . $item->quantity . ' x EUR ' . number_format($item->unitPrice, 2),
            'Subtotal excl. VAT: EUR ' . number_format($subtotal, 2),
            'VAT ' . $this->vatLabel($vatRate) . ': EUR ' . number_format($vatAmount, 2),
            'Item total incl. VAT: EUR ' . number_format($item->lineTotal, 2),
            '',
        ];
    }

    /**
     * @param PurchasedItem[] $purchasedItems
     * @return string[]
     */
    // This method returns the printable totals block for the full invoice. //
    private function invoiceTotalsBlock(array $purchasedItems, Order $order): array
    {
        $subtotal = 0.0;
        $vatTotal = 0.0;

        foreach ($purchasedItems as $item) {
            $itemSubtotal = $this->subtotalExcludingVat($item->lineTotal, $this->vatRate($item));
            $subtotal += $itemSubtotal;
            $vatTotal += $item->lineTotal - $itemSubtotal;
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

    // This method returns the VAT rate for one purchased item based on the event type. //
    private function vatRate(PurchasedItem $item): float
    {
        return strtolower($item->eventType) === 'yummy' ? 0.21 : 0.09;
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

