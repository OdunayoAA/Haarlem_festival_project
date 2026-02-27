<?php

namespace App\Services;

use App\Models\Story;
use App\Dto\StoryUpdatePayload;

interface IStoryService
{
    public function getStoryContent(): Story;

    public function update(StoryUpdatePayload $payload): void;
}
