<?php

namespace App\ViewModels\Admin\History;

use App\Models\Admin\History\HistoryDetailPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class HistoryDetailPageAdminViewModel
{
    public function __construct(
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly HistoryDetailPageState $state,
    ) {}

    // Builds the History detail admin viewmodel from state. //
    public static function fromState(HistoryDetailPageState $state): self
    {
        return new self('/admin/history/events/' . $state->eventId . '/page', '/admin/history/events', $state);
    }

    // Resolves one preview path for the admin form. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
