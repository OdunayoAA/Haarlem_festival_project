<?php

namespace App\ViewModels\Admin\Pages;

final class PageFormViewModel
{
    /**
     * @param array<string, string> $inputs
     * @param array<string, string> $errors
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $inputs,
        public readonly array $errors,
    ) {}
}