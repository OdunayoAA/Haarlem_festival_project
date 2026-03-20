<?php

namespace App\Models\Cms;

final class CmsSectionImageFieldDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly bool $required = false,
    ) {}
}
