<?php

namespace App\Models\Database\Content;

final class Page
{
    public ?int $pageDefinitionId;
    public ?int $eventId;
    public ?int $eventTypeId;
    public string $eventType;
    public string $pageDefinitionCode;
    public array $sections;

    public function __construct(
        public ?int $id = null,
        public ?int $page_definition_id = null,
        public ?int $event_id = null,
        public ?int $event_type_id = null,
        public ?string $title = null,
        public ?string $slug = null,
        public int $created_by = 0,
        ?string $event_type = null,
        ?string $page_definition_code = null,
        array $sections = [],
    ) {
        $this->pageDefinitionId = $this->page_definition_id;
        $this->eventId = $this->event_id;
        $this->eventTypeId = $this->event_type_id;
        $this->eventType = (string) ($event_type ?? '');
        $this->pageDefinitionCode = (string) ($page_definition_code ?? '');
        $this->sections = $sections;
    }

    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : (isset($row['page_id']) ? (int) $row['page_id'] : null),
            page_definition_id: isset($row['page_definition_id']) ? (int) $row['page_definition_id'] : null,
            event_id: isset($row['event_id']) ? (int) $row['event_id'] : null,
            event_type_id: isset($row['event_type_id']) ? (int) $row['event_type_id'] : null,
            title: isset($row['title']) ? (string) $row['title'] : null,
            slug: isset($row['slug']) ? (string) $row['slug'] : null,
            created_by: (int) ($row['created_by'] ?? 0),
            event_type: isset($row['event_type']) ? (string) $row['event_type'] : null,
            page_definition_code: isset($row['page_definition_code']) ? (string) $row['page_definition_code'] : null,
        );
    }
}
