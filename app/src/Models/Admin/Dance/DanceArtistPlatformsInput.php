<?php

namespace App\Models\Admin\Dance;

final class DanceArtistPlatformsInput
{
    public function __construct(public readonly string $platformList) {}
}
