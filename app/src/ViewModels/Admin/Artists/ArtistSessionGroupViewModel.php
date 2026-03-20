<?php

namespace App\ViewModels\Admin\Artists;

final class ArtistSessionGroupViewModel
{
    /**
     * @param ArtistSessionOptionViewModel[] $options
     */
    public function __construct(
        public readonly string $eventTypeLabel,
        public readonly array $options,
    ) {}
}