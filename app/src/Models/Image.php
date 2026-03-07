<?php

namespace App\Models;

class Image {
       public function __construct(
        public readonly string $fileName,
        public readonly string $imageType,
    ) {}

    public static function fromRow(array $row): self {
        return new self(
            fileName:  $row['file_name'],
            imageType: $row['image_type'],
        );
    }
}