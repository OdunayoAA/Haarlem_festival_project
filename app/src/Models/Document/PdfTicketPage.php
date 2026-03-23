<?php

namespace App\Models\Document;

final class PdfTicketPage
{
    /**
     * @param string[] $lines
     */
    public function __construct(
        public readonly string $title,
        public readonly array $lines,
        public readonly QrCodeMatrix $qrCode,
    ) {}
}
