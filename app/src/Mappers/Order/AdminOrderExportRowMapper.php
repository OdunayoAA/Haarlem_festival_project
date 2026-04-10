<?php

namespace App\Mappers\Order;

use App\Models\Admin\Order\AdminOrderExportRow;
use App\Models\Admin\Order\AdminOrderExportSource;
use App\Models\Commerce\Order\PurchasedItem;

final class AdminOrderExportRowMapper
{
    /**
     * @param AdminOrderExportSource[] $sources
     * @return AdminOrderExportRow[]
     */
    // Maps the loaded admin order export sources into typed export rows. //
    public function mapSourcesToExportRows(array $sources): array
    {
        $rows = [];

        foreach ($sources as $source) {
            foreach ($this->mapSingleOrderSourceToRows($source) as $row) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /** @return AdminOrderExportRow[] */
    // Maps one loaded admin order into one or more export rows. //
    private function mapSingleOrderSourceToRows(AdminOrderExportSource $source): array
    {
        if ($source->lines === []) {
            return [$this->buildFallbackRowWithoutLines($source)];
        }

        $rows = [];
        /** @var PurchasedItem[] $purchasedItems */
        $purchasedItems = $source->lines;

        foreach ($purchasedItems as $line) {
            $rows[] = $this->mapPurchasedItemToExportRow($source, $line);
        }

        return $rows;
    }

    // Maps one order without stored lines into a single export row. //
    private function buildFallbackRowWithoutLines(AdminOrderExportSource $source): AdminOrderExportRow
    {
        return new AdminOrderExportRow(
            orderId: (string) ($source->order->id ?? 0),
            invoiceNumber: $this->invoiceNumber($source),
            invoiceDate: $this->invoiceDate($source),
            orderDate: $this->displayDate($source->order->createdAt),
            customerName: (string) ($source->user?->name ?? 'Unknown user'),
            customerEmail: (string) ($source->user?->email ?? ''),
            customerPhone: $this->normalizeDisplayValue($source->user?->phone),
            customerAddress: $this->normalizeDisplayValue($source->user?->address),
            status: strtoupper($source->order->status),
            paymentMethod: $this->normalizeDisplayValue($source->payment?->paymentMethod),
            paymentStatus: strtoupper((string) ($source->payment?->status ?? '')),
            paymentDate: $this->displayDate($source->payment?->createdAt),
            paidAmount: $this->paidAmount($source),
            itemTitle: '',
            itemDetails: '',
            quantity: '0',
            subtotalExVat: '0.00',
            vatRate: '',
            vatAmount: '0.00',
            lineTotal: '0.00',
            orderTotal: number_format($source->order->totalAmount, 2, '.', ''),
        );
    }

    // Maps one stored purchased item into one export row. //
    private function mapPurchasedItemToExportRow(AdminOrderExportSource $source, PurchasedItem $line): AdminOrderExportRow
    {
        $vatRate = $this->vatRate($line);
        $subtotal = $this->subtotalExcludingVat($line->lineTotal, $vatRate);
        $vatAmount = $line->lineTotal - $subtotal;

        return new AdminOrderExportRow(
            orderId: (string) ($source->order->id ?? 0),
            invoiceNumber: $this->invoiceNumber($source),
            invoiceDate: $this->invoiceDate($source),
            orderDate: $this->displayDate($source->order->createdAt),
            customerName: (string) ($source->user?->name ?? 'Unknown user'),
            customerEmail: (string) ($source->user?->email ?? ''),
            customerPhone: $this->normalizeDisplayValue($source->user?->phone),
            customerAddress: $this->normalizeDisplayValue($source->user?->address),
            status: strtoupper($source->order->status),
            paymentMethod: $this->normalizeDisplayValue($source->payment?->paymentMethod),
            paymentStatus: strtoupper((string) ($source->payment?->status ?? '')),
            paymentDate: $this->displayDate($source->payment?->createdAt),
            paidAmount: $this->paidAmount($source),
            itemTitle: $line->lineTitle,
            itemDetails: $this->normalizeDisplayValue($line->lineSubtitle),
            quantity: (string) $line->quantity,
            subtotalExVat: number_format($subtotal, 2, '.', ''),
            vatRate: (string) (int) round($vatRate * 100) . '%',
            vatAmount: number_format($vatAmount, 2, '.', ''),
            lineTotal: number_format($line->lineTotal, 2, '.', ''),
            orderTotal: number_format($source->order->totalAmount, 2, '.', ''),
        );
    }

    // Builds the invoice number label used by the admin export. //
    private function invoiceNumber(AdminOrderExportSource $source): string
    {
        return 'INV-' . str_pad((string) ($source->order->id ?? 0), 6, '0', STR_PAD_LEFT);
    }

    // Resolves the invoice date for one export row. //
    private function invoiceDate(AdminOrderExportSource $source): string
    {
        return $this->displayDate($source->payment?->createdAt ?? $source->order->createdAt);
    }

    // Resolves the paid amount for one export row. //
    private function paidAmount(AdminOrderExportSource $source): string
    {
        return number_format($source->payment?->status === 'successful' ? $source->payment->amount : 0.0, 2, '.', '');
    }

    // Resolves the VAT rate for one stored purchased item. //
    private function vatRate(PurchasedItem $line): float
    {
        return strtolower($line->eventType) === 'yummy' ? 0.21 : 0.09;
    }

    // Calculates the subtotal excluding VAT for one stored line total. //
    private function subtotalExcludingVat(float $grossAmount, float $vatRate): float
    {
        return round($grossAmount / (1 + $vatRate), 2);
    }

    // Formats one stored timestamp for export output. //
    private function displayDate(?string $value): string
    {
        return $value !== null && $value !== ''
            ? (new \DateTimeImmutable($value))->format('Y-m-d H:i:s')
            : '';
    }

    // Formats one optional export value into a safe string. //
    private function normalizeDisplayValue(?string $value): string
    {
        $trimmedValue = trim((string) $value);
        return $trimmedValue !== '' ? $trimmedValue : '';
    }
}

