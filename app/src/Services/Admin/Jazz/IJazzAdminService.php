<?php

namespace App\Services\Admin\Jazz;

use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Jazz\JazzDetailPageState;
use App\Models\Admin\Jazz\JazzLandingPageState;

interface IJazzAdminService
{
    // Get: Loads the Jazz landing page state. //
    public function getLandingPageState(): JazzLandingPageState;

    // Post: Updates the Jazz landing page state. //
    public function updateLandingPage(array $post, array $files): JazzLandingPageState;

    // Get: Loads one Jazz detail page state. //
    public function getDetailPageState(int $eventId): JazzDetailPageState;

    // Post: Updates one Jazz detail page state. //
    public function updateDetailPage(int $eventId, array $post, array $files): JazzDetailPageState;

    // Get: Loads the Jazz event list. //
    public function getEvents(): array;

    // Get: Loads the Jazz create-event state. //
    public function getCreateEventState(): AdminEventFormState;

    // Post: Loads the submitted Jazz create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState;

    // Get: Loads one Jazz edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState;

    // Post: Loads the submitted Jazz edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState;

    // Post: Stores one Jazz event. //
    public function createEvent(AdminEventFormState $state, int $userId): int;

    // Post: Updates one Jazz event. //
    public function updateEvent(AdminEventFormState $state): bool;

    // Post: Deletes one Jazz event. //
    public function deleteEvent(int $eventId): void;
}
