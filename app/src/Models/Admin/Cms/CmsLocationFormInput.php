<?php

namespace App\Models\Admin\Cms;

final class CmsLocationFormInput
{
    public function __construct(
        public readonly string  $name    = '',
        public readonly string  $address = '',
        public readonly string  $city    = '',
        public readonly ?string $lat     = null,
        public readonly ?string $lng     = null,
    ) {}

    // Creates the empty location form input used by the admin create flow. //
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed location form input from the posted admin request body. //
    public static function fromRequest(array $request): self
    {
        $lat = trim((string) ($request['lat'] ?? ''));
        $lng = trim((string) ($request['lng'] ?? ''));

        return new self(
            name:    trim((string) ($request['name']    ?? '')),
            address: trim((string) ($request['address'] ?? '')),
            city:    trim((string) ($request['city']    ?? '')),
            lat:     $lat !== '' && is_numeric($lat) ? $lat : null,
            lng:     $lng !== '' && is_numeric($lng) ? $lng : null,
        );
    }
}
