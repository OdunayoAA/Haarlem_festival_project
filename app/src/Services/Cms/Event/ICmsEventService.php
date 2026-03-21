<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Event;

interface ICmsEventService
{
    /**
     * @return CmsManagedEvent[]
     */
    // Loads every managed event with its linked detail page metadata for the admin CMS.
    public function getManagedEvents(): array;

    // Loads one event by id for the admin edit flow.
    public function getEventById(int $id): ?Event;

    // Loads the shared metadata needed to build the CMS event form.
    public function getEventFormOptions(): CmsEventFormOptions;

    // Builds one empty typed event form input for the admin create flow.
    public function buildEmptyEventFormInput(?int $eventTypeId = null): CmsEventFormInput;

    // Builds typed event form input from the posted admin request and uploaded files.
    public function buildEventFormInputFromRequest(array $request, array $files = []): CmsEventFormInput;

    // Resolves the typed event form input for an existing event.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput;

    // Validates one typed event form input against the shared DB rules.
    public function validateEventFormInput(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors;

    // Creates one event and its linked detail page from the typed CMS event form input.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy): int;

    // Updates one event and its linked detail page from the typed CMS event form input.
    public function updateEventFromInput(int $eventId, CmsEventFormInput $input): bool;

    // Deletes one event together with its linked shared CMS records.
    public function deleteEvent(int $eventId): bool;
}

