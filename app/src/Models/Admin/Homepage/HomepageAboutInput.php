<?php

namespace App\Models\Admin\Homepage;

use App\Models\Admin\Content\AdminUploadedFile;

final class HomepageAboutInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $accentWord,
        public readonly string $labelText,
        public readonly string $body,
        public readonly string $primaryImageUrl,
        public readonly AdminUploadedFile $primaryImageUpload = new AdminUploadedFile(),
        public readonly string $secondaryImageUrl = '',
        public readonly AdminUploadedFile $secondaryImageUpload = new AdminUploadedFile(),
        public readonly string $daysLabel = '',
        public readonly string $eventTypesLabel = '',
        public readonly string $venuesLabel = '',
    ) {}
}
