<?php

namespace App\ViewModels\Admin\Story;

use App\Models\Admin\Story\StoryLandingPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class StoryLandingPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly StoryLandingPageState $state,
    ) {}

    // Builds the Story landing admin viewmodel from the typed page state. //
    public static function fromState(StoryLandingPageState $state): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/story', '/admin/cms', $state->formError, $state);
    }

    // Resolves one stored media path for preview rendering. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
