<?php

namespace App\Services\Admin\Story;

use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Database\Event\Event;

interface IStoryDetailPageService
{
    // Get: Loads one Story detail page using the real public payload fields. //
    public function getEventDetailPageState(int $eventId): StoryDetailPageState;

    // Post: Updates one Story detail page using the real public payload fields. //
    public function updateEventDetailPage(int $eventId, array $post, array $files): StoryDetailPageState;

    // Post: Creates the linked fixed Story detail page. //
    public function createEventDetailPage(Event $event, int $userId): void;

    // Post: Updates the linked Story detail page title and slug. //
    public function syncEventDetailPageMeta(Event $event): void;

    // Post: Deletes the linked fixed Story detail page. //
    public function deleteEventDetailPage(int $eventId): void;
}
