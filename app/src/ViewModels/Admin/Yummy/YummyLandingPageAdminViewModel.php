<?php

namespace App\ViewModels\Admin\Yummy;

use App\Models\Admin\Yummy\YummyLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class YummyLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly YummyLandingPageState $state,
    ) {}

    public static function fromState(YummyLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/yummy', '/admin/cms', $state->formError, $state);
    }

    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
