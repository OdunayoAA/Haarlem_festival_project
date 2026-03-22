<?php

namespace App\Models\Cms;

final class CmsLocationFormInput
{
    public function __construct(
        public readonly string $name = '',
        public readonly string $address = '',
        public readonly string $city = '',
    ) {}

    // Creates the empty location form input used by the admin create flow.
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed location form input from the posted admin request body.
    public static function fromRequest(array $request): self
    {
        return new self(
            name: trim((string) ($request['name'] ?? '')),
            address: trim((string) ($request['address'] ?? '')),
            city: trim((string) ($request['city'] ?? '')),
        );
    }
}
