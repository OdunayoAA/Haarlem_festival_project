<?php

namespace App\ViewModels\Admin\Dance;

use App\Models\Admin\Dance\DanceArtistPageState;

final class DanceArtistPageAdminViewModel
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly string $formAction,
        public readonly string $backUrl,
        public readonly string $formError,
        public readonly DanceArtistPageState $state,
    ) {}

    public static function fromState(DanceArtistPageState $state, int $artistId): self
    {
        return new self($state->pageTitle, $state->slug, '/admin/dance/artists/' . $artistId . '/page', '/admin/dance/artists', $state->formError, $state);
    }
}
