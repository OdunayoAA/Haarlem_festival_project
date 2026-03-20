<?php

namespace App\Models\Cms;

final class CmsPageDefinition
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $code,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $pageType,
        public readonly ?int $eventTypeId,
        public readonly bool $isActive,
    ) {}

    // Maps one cms page definition row from the shared DB into the typed model.
    public static function fromRow(array $row): self
    {
        return new self(
            id: isset($row['id']) ? (int) $row['id'] : null,
            code: trim((string) ($row['code'] ?? '')),
            title: trim((string) ($row['title'] ?? '')),
            slug: trim((string) ($row['slug'] ?? '')),
            pageType: trim((string) ($row['page_type'] ?? ($row['page_kind'] ?? ''))),
            eventTypeId: isset($row['event_type_id']) ? (int) $row['event_type_id'] : null,
            isActive: (bool) ($row['is_active'] ?? true),
        );
    }
}
