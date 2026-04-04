<?php

namespace App\Services\Document;

use App\Models\Document\QrCodeMatrix;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

final class TicketQrCodeBuilder implements ITicketQrCodeBuilder
{
    // Stores the ticket code — QR is rendered on the web page only, not in PDF.
    public function build(string $value): QrCodeMatrix
    {
        return new QrCodeMatrix(strtoupper(trim($value)), 0, []);
    }

    // Returns a scannable SVG QR code for display on the ticket web page.
    public function svg(QrCodeMatrix $qrCode, int $moduleSize = 8): string
    {
        return (new SvgWriter())->write(new QrCode($qrCode->value))->getString();
    }
}
