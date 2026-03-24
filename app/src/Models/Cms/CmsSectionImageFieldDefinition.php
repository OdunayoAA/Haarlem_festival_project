<?php

namespace App\Models\Cms;

final class CmsSectionImageFieldDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly bool $required = false,
        public readonly string $storageKind = 'image',
        public readonly string $accept = '.jpg,.jpeg,.png,.webp,.gif,.svg',
    ) {}
}
