<?php

namespace App\Services\Document;

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

final class TicketQrCodeBuilder implements ITicketQrCodeBuilder
{
    // Returns a scannable SVG QR code for the given ticket code. //
    public function buildQrCodeSvg(string $value): string
    {
        return (new SvgWriter())->write(new QrCode(strtoupper(trim($value))))->getString();
    }
}

