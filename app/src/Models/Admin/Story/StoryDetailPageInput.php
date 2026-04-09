<?php

namespace App\Models\Admin\Story;

final class StoryDetailPageInput
{
    public function __construct(
        public readonly StoryHeroSectionInput $hero,
        public readonly StoryInfoPanelsSectionInput $infoPanels,
        public readonly StoryHighlightsSectionInput $highlights,
        public readonly StoryMediaScheduleSectionInput $mediaSchedule,
        public readonly StoryGallerySectionInput $gallery,
    ) {}
}
