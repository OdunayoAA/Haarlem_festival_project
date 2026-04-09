<?php

namespace App\Models\Admin\Story;

final class StoryInfoPanelsSectionInput
{
    public function __construct(
        public readonly int $sectionId,
        public readonly string $leftInfoTitle,
        public readonly string $leftInfoBody,
        public readonly string $leftInfoNote,
        public readonly string $rightInfoTitle,
        public readonly string $rightInfoBody,
    ) {}
}
