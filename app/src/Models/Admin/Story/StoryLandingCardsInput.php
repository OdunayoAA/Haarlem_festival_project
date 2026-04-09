<?php

namespace App\Models\Admin\Story;

final class StoryLandingCardsInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $introBody,
        public readonly string $filtersLabel,
        public readonly string $allFilterLabel,
        public readonly string $timeLabel,
        public readonly string $locationLabel,
        public readonly string $cardActionLabel,
        public readonly string $bottomCtaEyebrow,
        public readonly string $bottomCtaTitle,
        public readonly string $bottomCtaBody,
        public readonly string $bottomCtaButtonLabel,
        public readonly string $bottomCtaButtonHref,
    ) {}
}
