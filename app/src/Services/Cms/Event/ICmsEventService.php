<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Cms\CmsSectionFormState;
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

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable detail-page blocks for the selected create-event event type.
    public function buildDetailBlocksForCreate(?int $eventTypeId): array;

    // Builds typed event form input from the posted admin request and uploaded files.
    public function buildEventFormInputFromRequest(array $request, array $files = []): CmsEventFormInput;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted detail-page blocks for the selected create-event event type.
    public function buildSubmittedDetailBlocksForCreate(CmsEventFormInput $input, array $request, array $files): array;

    // Resolves the typed event form input for an existing event.
    public function buildEventFormInputFromEvent(Event $event): CmsEventFormInput;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable detail-page blocks for one stored event.
    public function buildDetailBlocksFromEvent(Event $event): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the submitted detail-page blocks for one stored event.
    public function buildSubmittedDetailBlocksFromEvent(int $eventId, array $request, array $files): array;

    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    // Tells the controller whether the submitted event detail-page blocks contain validation errors.
    public function detailBlocksHaveErrors(array $detailBlocks): bool;

    // Validates one typed event form input against the shared DB rules.
    public function validateEventFormInput(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors;

    // Creates one event and its linked detail page from the typed CMS event form input.
    public function createEventFromInput(CmsEventFormInput $input, int $createdBy, array $detailBlocks = []): int;

    // Updates one event and its linked detail page from the typed CMS event form input.
    public function updateEventFromInput(int $eventId, CmsEventFormInput $input, array $detailBlocks = []): bool;

    // Deletes one event together with its linked shared CMS records.
    public function deleteEvent(int $eventId): bool;
}


