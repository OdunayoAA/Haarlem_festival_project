<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryHeroSectionInput
{
    public function __construct(
        public readonly int $sectionId,
        public readonly string $imageUrl,
        public readonly string $backLabel,
        public readonly string $paragraphOne,
        public readonly string $paragraphTwo,
        public readonly string $paragraphThree,
        public readonly string $imageCaption,
        public readonly string $reserveLabel,
        public readonly string $imageAlt,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
