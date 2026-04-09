<?php

namespace App\ViewModels\Admin;

final class AdminLinkActionViewModel
{
    public function __construct(
        public readonly string $url,
        public readonly string $label,
        public readonly string $cssClass,
    ) {}
}
