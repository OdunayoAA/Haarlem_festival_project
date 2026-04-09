<?php

namespace App\ViewModels\Admin\Yummy;

use App\Models\Admin\Yummy\YummyDetailPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class YummyDetailPageAdminViewModel
{
    public function __construct(
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly YummyDetailPageState $state,
    ) {}

    // Builds the Yummy detail admin viewmodel from state. //
    public static function fromState(YummyDetailPageState $state): self
    {
        return new self('/admin/yummy/events/' . $state->eventId . '/page', '/admin/yummy/events', $state);
    }

    // Resolves one preview path for the admin form. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
