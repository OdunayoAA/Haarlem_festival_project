<?php

namespace App\Models\Admin\Yummy;

final class YummyDetailPageInput
{
    public function __construct(
        public readonly string $heroEyebrow,
        public readonly string $heroButtonText,
        public readonly string $heroButtonUrl,
        public readonly string $aboutTitle,
        public readonly string $aboutBadge,
        public readonly string $aboutBody,
        public readonly string $sessionsTitle,
        public readonly string $sessionsBody,
        public readonly string $availabilityLabel,
        public readonly string $emptyStateLabel,
        public readonly string $sessionPrefix,
        public readonly string $pricingTitle,
        public readonly string $pricingBody,
        public readonly string $chefTitle,
        public readonly string $chefBody,
        public readonly string $chefImageUrl,
        public readonly string $chefArcText,
        public readonly string $galleryTitle,
        public readonly string $galleryEmptyText,
        public readonly string $reservationTitle,
        public readonly string $reservationBody,
        public readonly string $reservationButtonText,
        public readonly string $reservationModalTitle,
        public readonly string $reservationModalSubtitle,
    ) {}
}
