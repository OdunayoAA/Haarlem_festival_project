<?php

namespace App\Services\Admin\Story;

use App\Models\Admin\Story\StoryDetailPageState;

interface IStoryDetailPageService
{
    // Get: Loads one Story detail page using the real public payload fields. //
    public function getState(int $eventId): StoryDetailPageState;

    // Post: Updates one Story detail page using the real public payload fields. //
    public function update(int $eventId, array $post, array $files): StoryDetailPageState;
}
