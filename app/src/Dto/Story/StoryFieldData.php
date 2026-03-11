<?php

namespace App\Dto\Story;

final class StoryFieldData
{
    // Build one Story field value payload.
    public function __construct(
        public string $sectionKey,
        public string $fieldKey,
        public string $value,
    ) {}
}
