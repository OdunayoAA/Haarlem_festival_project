<?php

namespace App\ViewModels\Admin\Jazz;

use App\Models\Admin\Jazz\JazzLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class JazzLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly JazzLandingPageState $state,
    ) {}

    // Builds the Jazz landing admin viewmodel from state. //
    public static function fromState(JazzLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/jazz', '/admin/cms', $state->formError, $state);
    }

    // Resolves one stored media path for preview rendering. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
