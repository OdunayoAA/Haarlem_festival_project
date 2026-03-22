<?php

namespace App\Models\Order;

final class AdminOrderExportFile
{
    public function __construct(
        public readonly string $fileName,
        public readonly string $contentType,
        public readonly string $content,
    ) {}
}
