<?php

namespace App\Models\Admin\History;

use App\Models\Admin\Content\AdminUploadedFile;

final class HistoryLandingAboutInput
{
    public function __construct(
        public readonly string $labelText,
        public readonly string $heading,
        public readonly string $body,
        public readonly string $cardImageUrl,
        public readonly AdminUploadedFile $cardImageUpload = new AdminUploadedFile(),
        public readonly string $cardBulletText = '',
        public readonly string $cardHeading = '',
    ) {}
}
