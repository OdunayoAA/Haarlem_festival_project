<?php

namespace App\Models\Admin\Cms;

final class CmsCuisineFormInput
{
    public function __construct(
        public readonly string $name = '',
    ) {}

    // Creates the empty cuisine form input used by the admin create flow. //
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed cuisine form input from the posted admin request body. //
    public static function fromRequest(array $request): self
    {
        return new self(
            name: trim((string) ($request['name'] ?? '')),
        );
    }
}
