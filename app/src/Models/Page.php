<?php
// App/Models/Page.php
namespace App\Models;

class Page {
    public function __construct(
        public readonly int     $id,
        public readonly ?int    $eventId,
        public readonly ?int    $eventTypeId,
        public readonly string  $title,
        public readonly string  $slug,
        public readonly string  $eventType,
        public array            $sections = [],   // ← must have default []
    ) {}

    public static function fromRow(array $row): self {
        return new self(
            id:          (int) $row['id'],
            eventId:     isset($row['event_id'])      ? (int) $row['event_id']      : null,
            eventTypeId: isset($row['event_type_id']) ? (int) $row['event_type_id'] : null,
            title:       $row['title'],
            slug:        $row['slug'],
            eventType:   $row['event_type'],
        );
    }
}