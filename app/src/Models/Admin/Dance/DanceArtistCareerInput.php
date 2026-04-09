<?php

namespace App\Models\Admin\Dance;

final class DanceArtistCareerInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $body,
    ) {}
}
