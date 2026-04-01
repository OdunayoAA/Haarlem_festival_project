<?php

namespace App\Services\Document;

use App\Models\Document\QrCodeMatrix;

interface ITicketQrCodeBuilder
{
    public function build(string $value): QrCodeMatrix;

    public function svg(QrCodeMatrix $qrCode, int $moduleSize = 8): string;
}