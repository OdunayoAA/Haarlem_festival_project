<?php

namespace App\Services\Admin\Story;

use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Story\StoryDetailPageState;

interface IStoryAdminService
{
    // Get: Loads the Story landing page state. //
    public function getPageState(): EditablePageState;

    // Post: Updates the Story landing page state. //
    public function updatePage(array $post, array $files): EditablePageState;

    // Get: Loads one Story detail page state. //
    public function getDetailPageState(int $eventId): StoryDetailPageState;

    // Post: Updates one Story detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): StoryDetailPageState;

    // Get: Loads the Story event list. //
    public function getEvents(): array;

    // Get: Loads the Story create-event state. //
    public function getCreateEventState(): AdminEventFormState;

    // Post: Loads the submitted Story create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState;

    // Get: Loads one Story edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState;

    // Post: Loads the submitted Story edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState;

    // Post: Stores one Story event. //
    public function createEvent(AdminEventFormState $state, int $userId): int;

    // Post: Updates one Story event. //
    public function updateEvent(AdminEventFormState $state): bool;

    // Post: Deletes one Story event. //
    public function deleteEvent(int $eventId): void;
}
