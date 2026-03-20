<?php

namespace App\Models\Cms;

final class CmsSectionFormInput
{
    /**
     * @param array<string, string> $structuredValues
     * @param array<string, string> $structuredImagePaths
     * @param array<string, CmsUploadedFile> $structuredImageUploads
     */
    public function __construct(
        public readonly string $sectionType = '',
        public readonly string $title = '',
        public readonly string $subtitle = '',
        public readonly string $labelText = '',
        public readonly string $content = '',
        public readonly string $buttonText = '',
        public readonly string $buttonUrl = '',
        public readonly string $imageUrl = '',
        public readonly string $sortOrder = '0',
        public readonly bool $isVisible = true,
        public readonly array $structuredValues = [],
        public readonly array $structuredImagePaths = [],
        public readonly CmsUploadedFile $imageUpload = new CmsUploadedFile(),
        public readonly array $structuredImageUploads = [],
    ) {}

    // Creates an empty section form input for the selected section type.
    public static function empty(string $sectionType): self
    {
        return new self(sectionType: trim($sectionType));
    }

    // Returns one structured field value for the generic section form.
    public function structuredValue(string $key): string
    {
        return trim((string) ($this->structuredValues[$key] ?? ''));
    }

    // Returns one stored structured image path for the generic section form.
    public function structuredImagePath(string $key): string
    {
        return trim((string) ($this->structuredImagePaths[$key] ?? ''));
    }
}
