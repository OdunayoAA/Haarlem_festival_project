<?php

namespace App\Models\Cms;

final class CmsEventMediaSlotDefinition
{
    public function __construct(
        public readonly string $imageType,
        public readonly string $label,
        public readonly string $helpText = '',
    ) {}
}
