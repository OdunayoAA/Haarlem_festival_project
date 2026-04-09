<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryMediaScheduleSectionInput
{
    public function __construct(
        public readonly int $sectionId,
        public readonly string $mediaLeftTitle,
        public readonly string $mediaLeftImage,
        public readonly string $mediaLeftImageAlt,
        public readonly string $previewVideo,
        public readonly string $previewTitle,
        public readonly string $previewMeta,
        public readonly string $previewTipPrimary,
        public readonly string $previewTipSecondary,
        public readonly string $mediaRightTitle,
        public readonly string $scheduleIntro,
        public readonly string $scheduleNote,
        public readonly string $scheduleDayLabel,
        public readonly string $scheduleTimeLabel,
        public readonly string $scheduleShowLabel,
        public readonly string $scheduleLanguageLabel,
        public readonly string $schedulePriceLabel,
        public readonly string $scheduleActionLabel,
        public readonly AdminUploadedFile $mediaLeftImageUpload = new AdminUploadedFile(),
    ) {}
}
