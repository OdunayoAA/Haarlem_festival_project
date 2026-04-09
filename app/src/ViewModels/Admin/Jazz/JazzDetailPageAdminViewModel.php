<?php

namespace App\ViewModels\Admin\Jazz;

use App\Models\Admin\Jazz\JazzDetailPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class JazzDetailPageAdminViewModel
{
    public function __construct(
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly JazzDetailPageState $state,
    ) {}

    // Builds the Jazz detail admin viewmodel from state. //
    public static function fromState(JazzDetailPageState $state): self
    {
        return new self('/admin/jazz/events/' . $state->eventId . '/page', '/admin/jazz/events', $state);
    }

    // Resolves one preview path for the admin form. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
