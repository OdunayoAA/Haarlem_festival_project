<?php

namespace App\Models\Admin\Cms;

final class CmsHallFormInput
{
    public function __construct(
        public readonly ?int $locationId = null,
        public readonly string $name = '',
        public readonly string $capacity = '',
    ) {}

    // Creates the empty hall form input used by the admin create flow. //
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed hall form input from the posted admin request body. //
    public static function fromRequest(array $request): self
    {
        return new self(
            locationId: self::parseNullableInt($request['location_id'] ?? null),
            name: trim((string) ($request['name'] ?? '')),
            capacity: trim((string) ($request['capacity'] ?? '')),
        );
    }

    // Converts the posted location identifier into a nullable integer. //
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }
}
