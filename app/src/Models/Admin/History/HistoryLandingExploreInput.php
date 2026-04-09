<?php

namespace App\Models\Admin\History;

use App\Models\Admin\Content\AdminUploadedFile;

final class HistoryLandingExploreInput
{
    public function __construct(
        public readonly string $labelText,
        public readonly string $heading,
        public readonly string $bodyText,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $topLeftImageUrl,
        public readonly AdminUploadedFile $topLeftImageUpload = new AdminUploadedFile(),
        public readonly string $topLeftText = '',
        public readonly string $topRightText = '',
        public readonly string $bottomLeftText = '',
        public readonly string $bottomRightImageUrl = '',
        public readonly AdminUploadedFile $bottomRightImageUpload = new AdminUploadedFile(),
        public readonly string $bottomRightText = '',
    ) {}
}
