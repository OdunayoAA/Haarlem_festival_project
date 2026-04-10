<?php

namespace App\Services\Document;

interface ITicketQrCodeBuilder
{
    // Returns a scannable SVG QR code for the given ticket code. //
    public function buildQrCodeSvg(string $value): string;
}

