<?php

namespace App\Services\Admin\Story;

use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Admin\Story\StoryEventFormState;
use App\Models\Admin\Story\StoryLandingPageState;

interface IStoryAdminService
{
    // Get: Loads the Story landing page state. //
    public function getLandingPageState(): StoryLandingPageState;

    // Post: Updates the Story landing page state. //
    public function updateLandingPage(array $post, array $files): StoryLandingPageState;

    // Get: Loads one Story detail page state. //
    public function getEventDetailPageState(int $eventId): StoryDetailPageState;

    // Post: Updates one Story detail page state. //
    public function updateEventDetailPage(int $eventId, array $post, array $files): StoryDetailPageState;

    // Get: Loads the Story event list. //
    public function listStoryEvents(): array;

    // Get: Loads the Story create-event state. //
    public function getCreateEventFormState(): StoryEventFormState;

    // Post: Loads the submitted Story create-event state. //
    public function buildCreateEventFormStateFromRequest(array $post, array $files): StoryEventFormState;

    // Get: Loads one Story edit-event state. //
    public function getEditEventFormState(int $eventId): StoryEventFormState;

    // Post: Loads the submitted Story edit-event state. //
    public function buildEditEventFormStateFromRequest(int $eventId, array $post, array $files): StoryEventFormState;

    // Post: Stores one Story event. //
    public function createStoryEvent(StoryEventFormState $state, int $userId): int;

    // Post: Updates one Story event. //
    public function updateStoryEvent(StoryEventFormState $state): bool;

    // Post: Deletes one Story event. //
    public function deleteStoryEvent(int $eventId): void;
}
