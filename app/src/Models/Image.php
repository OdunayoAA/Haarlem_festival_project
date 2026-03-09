<?php

namespace App\Models;

final class Image
{
    public string $fileName;
    public string $imageType;

    public function __construct(
        public ?int $id = null,
        public ?int $event_id = null,
        public string $file_name = '',
        public string $image_type = '',
    ) {
        // Legacy aliases used by Yummy views.
        $this->fileName = $this->file_name;
        $this->imageType = $this->image_type;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int)$row['id'] : null,
            event_id: isset($row['event_id']) ? (int)$row['event_id'] : null,
            file_name: (string)($row['file_name'] ?? ''),
            image_type: (string)($row['image_type'] ?? ''),
        );
    }
}
