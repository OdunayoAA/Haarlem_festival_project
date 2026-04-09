<?php

namespace App\ViewModels\Admin\Story;

use App\Models\Admin\Story\StoryDetailPageState;
use App\Services\Admin\Support\PublicAssetPath;

final class StoryDetailPageAdminViewModel
{
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly StoryDetailPageState $state,
    ) {}

    // Builds the Story detail admin viewmodel from the typed page state. //
    public static function fromState(StoryDetailPageState $state): self
    {
        return new self($state->eventId, $state->eventTitle, $state->slug, '/admin/story/events/' . $state->eventId . '/page', '/admin/story/events', $state->formError, $state);
    }

    // Resolves one stored media path for preview rendering. //
    public function preview(string $value): string
    {
        return PublicAssetPath::resolve($value);
    }
}
