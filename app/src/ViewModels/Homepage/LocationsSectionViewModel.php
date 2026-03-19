<?php

namespace App\ViewModels\Homepage;

final class LocationsSectionViewModel
{
    /**
     * @param string[] $filterLabels
     */
    public function __construct(
        public string $title,
        public string $subtitle,
        public string $filterTitle,
        public string $filterHelp,
        public array $filterLabels,
        public string $bodyHtml,
        public string $mapImagePath,
        public string $mapImageAlt,
    ) {}
}