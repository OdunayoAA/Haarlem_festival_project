<?php

namespace App\Models\Admin\Cms;

final class CmsUploadedFile
{
    public function __construct(
        public readonly string $originalName = '',
        public readonly string $mimeType = '',
        public readonly string $temporaryPath = '',
        public readonly int $errorCode = UPLOAD_ERR_NO_FILE,
        public readonly int $size = 0,
    ) {}

    // Builds one typed uploaded file object from the raw PHP file payload. //
    public static function fromArray(mixed $file): self
    {
        if (!is_array($file)) {
            return new self();
        }

        return new self(
            originalName: (string) ($file['name'] ?? ''),
            mimeType: (string) ($file['type'] ?? ''),
            temporaryPath: (string) ($file['tmp_name'] ?? ''),
            errorCode: (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE),
            size: (int) ($file['size'] ?? 0),
        );
    }

    // Tells the CMS whether the admin actually selected a file to upload. //
    public function hasUpload(): bool
    {
        return $this->errorCode !== UPLOAD_ERR_NO_FILE;
    }
}
