<?php

namespace App\ViewModels\Admin\Orders;

use App\Models\Commerce\Order\TicketScanResult;

final class TicketScanResultViewModel
{
    public function __construct(
        public readonly bool $success,
        public readonly string $message,
        public readonly string $ticketCode,
        public readonly string $statusLabel,
        public readonly string $eventTitle,
        public readonly string $lineTitle,
        public readonly string $lineSubtitle,
        public readonly string $ticketOwner,
        public readonly string $scannedAtLabel,
    ) {}

    /**
     * Maps one ticket scan result into the scanner page result card.
     */
    public static function fromResult(TicketScanResult $result): self
    {
        return new self(
            success: $result->success,
            message: $result->message,
            ticketCode: $result->ticketCode,
            statusLabel: $result->status,
            eventTitle: $result->eventTitle,
            lineTitle: $result->lineTitle,
            lineSubtitle: $result->lineSubtitle,
            ticketOwner: $result->ticketOwner,
            scannedAtLabel: self::formatDate($result->scannedAt),
        );
    }

    /**
     * Formats the optional scanned timestamp for the scanner result.
     */
    private static function formatDate(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        return (new \DateTimeImmutable($value))->format('d M Y H:i');
    }
}