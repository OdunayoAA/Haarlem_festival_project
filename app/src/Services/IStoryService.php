<?php

namespace App\Services;

use App\Models\Story;
use App\Models\StoryCardsUpdate;
use App\Models\StoryDetailContentUpdate;
use App\Models\StoryDetailGalleryUpdate;
use App\Models\StoryDetailHighlightsUpdate;
use App\Models\StoryTextFieldUpdate;

interface IStoryService
{
    public function getStoryContent(): Story;

    public function updateTextField(StoryTextFieldUpdate $update): void;

    public function updateStoryCards(StoryCardsUpdate $update): void;

    public function updateDetailContent(StoryDetailContentUpdate $update): void;

    public function updateDetailHighlights(StoryDetailHighlightsUpdate $update): void;

    public function updateDetailGallery(StoryDetailGalleryUpdate $update): void;
}
