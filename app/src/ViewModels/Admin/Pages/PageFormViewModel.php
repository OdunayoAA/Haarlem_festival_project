<?php

namespace App\ViewModels\Admin\Pages;

use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class PageFormViewModel
{
    /**
     * @param array<string, string> $inputs
     * @param array<string, string> $errors
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param AdminSelectOptionViewModel[] $eventOptions
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $inputs,
        public readonly array $errors,
        public readonly array $eventTypeOptions,
        public readonly array $eventOptions,
    ) {}
}
