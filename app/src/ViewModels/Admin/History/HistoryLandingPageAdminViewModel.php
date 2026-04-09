<?php

namespace App\ViewModels\Admin\History;

use App\Models\Admin\History\HistoryLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class HistoryLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly HistoryLandingPageState $state,
    ) {}

    public static function fromState(HistoryLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/history', '/admin/cms', $state->formError, $state);
    }

    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
