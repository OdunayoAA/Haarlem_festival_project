<?php

namespace App\Models\Document;

final class QrCodeMatrix
{
    /**
     * @param array<int, array<int, bool>> $modules
     */
    public function __construct(
        public readonly string $value,
        public readonly int $size,
        public readonly array $modules,
    ) {}
}
