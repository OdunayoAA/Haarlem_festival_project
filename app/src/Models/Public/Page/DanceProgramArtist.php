<?php

namespace App\Models\Public\Page;

final class DanceProgramArtist
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly string $image_url,
    ) {}
}
