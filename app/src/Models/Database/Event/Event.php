<?php

namespace App\Models\Database\Event;

final class Event
{
    public function __construct(
        public ?int $id = null,
        public int $event_type_id = 0,
        public string $title = '',
        public string $slug = '',
        public ?string $description = null,
        public ?string $hero_image = null,
        public int $created_by = 0,
        public ?string $created_at = null,
        public ?string $promo_video_url = null,
        public ?string $promo_video_thumbnail = null,
        public ?string $eventTypeName = null,
    ) {}

    // Maps one event row from the shared DB into the typed event model. //
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            event_type_id: (int) ($row['event_type_id'] ?? 0),
            title: (string) ($row['title'] ?? ''),
            slug: (string) ($row['slug'] ?? ''),
            description: isset($row['description']) ? (string) $row['description'] : null,
            hero_image: isset($row['hero_image']) ? (string) $row['hero_image'] : null,
            created_by: (int) ($row['created_by'] ?? 0),
            created_at: isset($row['created_at']) ? (string) $row['created_at'] : null,
            promo_video_url: isset($row['promo_video_url']) ? (string) $row['promo_video_url'] : null,
            promo_video_thumbnail: isset($row['promo_video_thumbnail']) ? (string) $row['promo_video_thumbnail'] : null,
            eventTypeName: isset($row['event_type_name']) ? (string) $row['event_type_name'] : null,
        );
    }
}
