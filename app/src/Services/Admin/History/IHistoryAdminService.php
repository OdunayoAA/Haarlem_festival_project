<?php

namespace App\Services\Admin\History;

use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\History\HistoryDetailPageState;
use App\Models\Admin\History\HistoryLandingPageState;

interface IHistoryAdminService
{
    // Get: Loads the History landing page state. //
    public function getLandingPageState(): HistoryLandingPageState;

    // Post: Updates the History landing page state. //
    public function updateLandingPage(array $post, array $files): HistoryLandingPageState;

    // Get: Loads one History detail page state. //
    public function getDetailPageState(int $eventId): HistoryDetailPageState;

    // Post: Updates one History detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): HistoryDetailPageState;

    // Get: Loads the History event list. //
    public function getEvents(): array;

    // Get: Loads the History create-event state. //
    public function getCreateEventState(): AdminEventFormState;

    // Post: Loads the submitted History create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState;

    // Get: Loads one History edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState;

    // Post: Loads the submitted History edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState;

    // Post: Stores one History event. //
    public function createEvent(AdminEventFormState $state, int $userId): int;

    // Post: Updates one History event. //
    public function updateEvent(AdminEventFormState $state): bool;

    // Post: Deletes one History event. //
    public function deleteEvent(int $eventId): void;
}
