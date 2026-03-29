<?php

namespace App\Models\Cms;

final class CmsEventMediaSlotInput
{
    public function __construct(
        public readonly string $imageType,
        public readonly string $currentValue = '',
        public readonly CmsUploadedFile $upload = new CmsUploadedFile(),
    ) {}

    // Builds one empty event media-slot input row.
    public static function empty(string $imageType): self
    {
        return new self(imageType: $imageType);
    }
}
