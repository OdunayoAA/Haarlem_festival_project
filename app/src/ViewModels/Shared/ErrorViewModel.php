<?php

namespace App\ViewModels\Shared;

final class ErrorViewModel
{
    public function __construct(
        public string $title,
        public string $message,
        public int $statusCode,
    ) {}
}
