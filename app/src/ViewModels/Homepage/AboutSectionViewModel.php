<?php

namespace App\ViewModels\Homepage;

final class AboutSectionViewModel
{
    public function __construct(
        public string $kicker,
        public string $title,
        public string $bodyHtml,
    ) {}
}