<?php

namespace App\Models\Cms;

final class CmsSectionFieldDefinition
{
    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $type = 'text',
        public readonly string $kind = 'text',
        public readonly int $maxLength = 2000,
        public readonly bool $required = false,
    ) {}

    // Tells the CMS whether this structured section field should use the text editor.
    public function usesTextEditor(): bool
    {
        return $this->kind === 'html';
    }
}

