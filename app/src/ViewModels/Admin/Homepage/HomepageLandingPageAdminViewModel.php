<?php

namespace App\ViewModels\Admin\Homepage;

use App\Models\Admin\Homepage\HomepageLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class HomepageLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly HomepageLandingPageState $state,
    ) {}

    public static function fromState(HomepageLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/homepage', '/admin/cms', $state->formError, $state);
    }

    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
