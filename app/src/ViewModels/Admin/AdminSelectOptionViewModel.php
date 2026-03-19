<?php

namespace App\ViewModels\Admin;

final class AdminSelectOptionViewModel
{
    public function __construct(
        public readonly string $value,
        public readonly string $label,
        public readonly bool $selected = false,
    ) {}
}
