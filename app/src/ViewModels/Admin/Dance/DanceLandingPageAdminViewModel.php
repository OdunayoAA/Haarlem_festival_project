<?php

namespace App\ViewModels\Admin\Dance;

use App\Models\Admin\Dance\DanceLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class DanceLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly DanceLandingPageState $state,
    ) {}

    public static function fromState(DanceLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/dance', '/admin/cms', $state->formError, $state);
    }

    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
