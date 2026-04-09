<?php

namespace App\ViewModels\Admin\Dance;

use App\Models\Admin\Artist\AdminArtistFormState;
use App\ViewModels\Admin\Artists\ArtistFormViewModel;

final class DanceArtistFormViewModel
{
    public function __construct(public readonly ArtistFormViewModel $form) {}

    // Builds the Dance artist form viewmodel from the typed artist state. //
    public static function fromState(AdminArtistFormState $state): self
    {
        return new self(ArtistFormViewModel::fromFormState($state));
    }
}
