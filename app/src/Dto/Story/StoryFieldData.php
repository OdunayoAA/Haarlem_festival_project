<?php

namespace App\Dto\Story;

final class StoryFieldData
{
    public function __construct(
        public string $sectionKey,
        public string $fieldKey,
        public string $value,
    ) {}
}
