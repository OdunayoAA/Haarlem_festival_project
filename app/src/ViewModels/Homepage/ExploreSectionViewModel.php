<?php

namespace App\ViewModels\Homepage;

final class ExploreSectionViewModel
{
    public function __construct(
        public string $kicker,
        public string $title,
        public string $bodyHtml,
        public string $buttonLabel,
        public string $buttonHref,
        public ExploreTileViewModel $tileA,
        public ExploreTileViewModel $tileB,
        public ExploreTileViewModel $tileC,
        public ExploreTileViewModel $tileD,
    ) {}
}