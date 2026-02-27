<?php

namespace App\Services;

use App\Models\Story;
use App\Dto\StoryUpdatePayload;

interface IStoryService
{
    public function getStoryContent(): Story;

    public function updateFromRequest(array $postData, array $fileData): void;

    public function update(StoryUpdatePayload $payload): void;
}
