<?php

namespace App\Services\Admin\Dance;

use App\Models\Admin\Dance\DanceArtistPageState;

interface IDanceArtistPageService
{
    public function getArtistPageState(int $artistId): DanceArtistPageState;

    public function updateArtistPage(int $artistId, array $post): DanceArtistPageState;
}
