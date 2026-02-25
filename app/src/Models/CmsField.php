<?php

namespace App\Models;

final class CmsField
{
    public function __construct(
        public ?int $id = null,
        public int $section_id = 0,
        public string $field_key = '',
        public ?string $field_label = null,
        public string $field_type = 'text',
        public ?string $text_value = null,
        public ?float $number_value = null,
        public ?bool $boolean_value = null,
        public ?int $media_id = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {}
}
