<?php

namespace App\ViewModels\Admin\Orders;

final class OrderExportColumnViewModel
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly bool $checked,
    ) {}
}
