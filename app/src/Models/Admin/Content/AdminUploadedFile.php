<?php

namespace App\Models\Admin\Content;

final class AdminUploadedFile
{
    public function __construct(
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $temporaryPath = '',
        public readonly int $error = UPLOAD_ERR_NO_FILE,
        public readonly int $size = 0,
    ) {}

    // Tells the service whether one real uploaded file exists. //
    public function isUploaded(): bool
    {
        return $this->error === UPLOAD_ERR_OK
            && $this->temporaryPath !== ''
            && is_uploaded_file($this->temporaryPath);
    }
}
