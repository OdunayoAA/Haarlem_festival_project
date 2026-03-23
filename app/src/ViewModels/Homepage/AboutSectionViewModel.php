<?php

namespace App\ViewModels\Homepage;

final class AboutSectionViewModel
{
    public function __construct(
        public string $kicker,
        public string $title,
        public string $bodyHtml,
        public string $featureTitle,
        public string $featureBodyHtml,
        public string $featureButtonLabel,
        public string $featureButtonHref,
    ) {}
}
