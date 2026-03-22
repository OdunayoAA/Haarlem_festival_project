<?php

namespace App\ViewModels\Admin\Orders;

final class OrderExportFormatViewModel
{
    public function __construct(
        public readonly string $value,
        public readonly string $label,
        public readonly bool $checked,
    ) {}
}
