<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventEditorState;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsManagedEvent;

interface ICmsEventService
{
    /**
     * @return CmsManagedEvent[]
     */
    // Loads every managed event with its linked detail page metadata for the admin CMS.
    public function getManagedEvents(): array;

    // Loads the shared metadata needed to build the CMS event form.
    public function getEventFormOptions(): CmsEventFormOptions;

    // Loads the clean create-state used by the event CMS form.
    public function getCreateFormState(?int $eventTypeId = null): CmsEventEditorState;

    // Loads the clean edit-state used by the event CMS form.
    public function getEditFormState(int $eventId): CmsEventEditorState;

    // Builds the submitted create-state used by the event CMS form.
    public function getSubmittedCreateFormState(array $request, array $files): CmsEventEditorState;

    // Builds the submitted edit-state used by the event CMS form.
    public function getSubmittedEditFormState(int $eventId, array $request, array $files): CmsEventEditorState;

    // Creates one event from the typed CMS editor state.
    public function createEvent(CmsEventEditorState $state, int $createdBy): int;

    // Updates one event from the typed CMS editor state.
    public function updateEvent(CmsEventEditorState $state): bool;

    // Deletes one event together with its linked shared CMS records.
    public function deleteEvent(int $eventId): bool;
}
