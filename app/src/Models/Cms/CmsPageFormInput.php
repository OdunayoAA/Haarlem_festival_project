<?php

namespace App\Models\Cms;

use App\Enum\CmsPageType;
use App\Models\Page;

final class CmsPageFormInput
{
    public function __construct(
        public readonly CmsPageType $pageType = CmsPageType::Fixed,
        public readonly ?int $pageDefinitionId = null,
        public readonly ?int $eventId = null,
    ) {}

    // Creates an empty form input for the page create screen.
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed form input from the admin page request body.
    public static function fromRequest(array $request): self
    {
        $pageType = CmsPageType::tryFrom(trim((string) ($request['page_type'] ?? ($request['page_kind'] ?? '')))) ?? CmsPageType::Fixed;

        return new self(
            pageType: $pageType,
            pageDefinitionId: self::parseNullableInt($request['page_definition_id'] ?? null),
            eventId: self::parseNullableInt($request['event_id'] ?? null),
        );
    }

    // Builds typed form input from the stored page model when editing.
    public static function fromPage(Page $page, ?int $pageDefinitionId = null): self
    {
        return new self(
            pageType: self::detectPageType($page),
            pageDefinitionId: $pageDefinitionId,
            eventId: $page->event_id,
        );
    }

    // Parses a nullable integer value from the page form.
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }

    // Detects the stored page type from the shared page record.
    private static function detectPageType(Page $page): CmsPageType
    {
        if ($page->event_id !== null) {
            return CmsPageType::EventDetail;
        }

        if ($page->event_type_id !== null) {
            return CmsPageType::Landing;
        }

        return CmsPageType::Fixed;
    }
}
