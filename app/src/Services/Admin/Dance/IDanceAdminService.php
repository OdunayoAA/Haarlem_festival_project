<?php

namespace App\Services\Admin\Dance;

use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Dance\DanceArtistPageState;
use App\Models\Admin\Dance\DanceLandingPageState;
use App\Models\Admin\Event\AdminEventFormState;

interface IDanceAdminService
{
    // Get: Loads the Dance landing page state. //
    public function getLandingPageState(): DanceLandingPageState;

    // Post: Updates the Dance landing page state. //
    public function updateLandingPage(array $post, array $files): DanceLandingPageState;

    // Get: Loads the Dance event list. //
    public function getEvents(): array;

    // Get: Loads the Dance create-event state. //
    public function getCreateEventState(): AdminEventFormState;

    // Post: Loads the submitted Dance create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState;

    // Get: Loads one Dance edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState;

    // Post: Loads the submitted Dance edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState;

    // Post: Stores one Dance event. //
    public function createEvent(AdminEventFormState $state, int $userId): int;

    // Post: Updates one Dance event. //
    public function updateEvent(AdminEventFormState $state): bool;

    // Post: Deletes one Dance event. //
    public function deleteEvent(int $eventId): void;

    // Get: Loads the Dance artist list. //
    public function getArtists(): array;

    // Get: Loads the Dance create-artist state. //
    public function getCreateArtistState(): AdminArtistFormState;

    // Post: Loads the submitted Dance create-artist state. //
    public function getSubmittedCreateArtistState(array $post, array $files): AdminArtistFormState;

    // Get: Loads one Dance edit-artist state. //
    public function getEditArtistState(int $artistId): AdminArtistFormState;

    // Post: Loads the submitted Dance edit-artist state. //
    public function getSubmittedEditArtistState(int $artistId, array $post, array $files): AdminArtistFormState;

    // Post: Stores one Dance artist. //
    public function createArtist(AdminArtistFormState $state, int $userId): int;

    // Post: Updates one Dance artist. //
    public function updateArtist(AdminArtistFormState $state): bool;

    // Post: Deletes one Dance artist. //
    public function deleteArtist(int $artistId): void;

    // Get: Loads one Dance artist detail page state. //
    public function getArtistPageState(int $artistId): DanceArtistPageState;

    // Post: Updates one Dance artist detail page state. //
    public function updateArtistPage(int $artistId, array $post, array $files): DanceArtistPageState;
}
