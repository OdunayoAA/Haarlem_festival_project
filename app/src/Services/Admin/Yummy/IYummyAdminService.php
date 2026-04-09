<?php

namespace App\Services\Admin\Yummy;

use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Yummy\YummyDetailPageState;

interface IYummyAdminService
{
    // Get: Loads the Yummy landing page state. //
    public function getPageState(): EditablePageState;

    // Post: Updates the Yummy landing page state. //
    public function updatePage(array $post, array $files): EditablePageState;

    // Get: Loads one Yummy detail page state. //
    public function getDetailPageState(int $eventId): YummyDetailPageState;

    // Post: Updates one Yummy detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): YummyDetailPageState;

    // Get: Loads the Yummy event list. //
    public function getEvents(): array;

    // Get: Loads the Yummy create-event state. //
    public function getCreateEventState(): AdminEventFormState;

    // Post: Loads the submitted Yummy create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState;

    // Get: Loads one Yummy edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState;

    // Post: Loads the submitted Yummy edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState;

    // Post: Stores one Yummy event. //
    public function createEvent(AdminEventFormState $state, int $userId): int;

    // Post: Updates one Yummy event. //
    public function updateEvent(AdminEventFormState $state): bool;

    // Post: Deletes one Yummy event. //
    public function deleteEvent(int $eventId): void;
}
