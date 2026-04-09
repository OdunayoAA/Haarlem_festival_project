<?php

namespace App\Models\Database\Content;

class Image
{
    public function __construct(
        public readonly int     $id,
        public readonly ?int    $eventId,
        public readonly string  $fileName,
        public readonly string  $imageType,
        public readonly ?string $altText,
        public readonly int     $sortOrder,
    ) {}

    public static function fromRow(array $row): self
    {
        return new self(
            id:        (int)$row['id'],
            eventId:   isset($row['event_id']) ? (int)$row['event_id'] : null,
            fileName:  (string)$row['file_name'],
            imageType: (string)$row['image_type'],
            altText:   $row['alt_text']   ?? null,
            sortOrder: (int)($row['sort_order'] ?? 0),
        );
    }
}