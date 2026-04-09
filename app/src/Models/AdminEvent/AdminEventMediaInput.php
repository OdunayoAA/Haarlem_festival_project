<?php

namespace App\Models\AdminEvent;

use App\Models\AdminContent\AdminUploadedFile;

final class AdminEventMediaInput
{
    public function __construct(
        public readonly string $imageType,
        public readonly string $label,
        public readonly string $helpText,
        public readonly string $currentValue,
        public readonly AdminUploadedFile $upload = new AdminUploadedFile(),
    ) {}
}
