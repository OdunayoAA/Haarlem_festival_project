<?php

namespace App\Services\Admin\Support;

use App\Enum\EventType;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Admin\Event\AdminEventFormErrors;
use App\Models\Admin\Event\AdminEventFormInput;
use App\Models\Admin\Event\AdminEventFormOptions;
use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Event\EventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;

final class EventFormValidator
{
    public static function createDefault(): self
    {
        return new self(new EventRepository(), new ArtistRepository(), new PageRepository());
    }

    public function __construct(
        private IEventRepository $eventRepository,
        private IArtistRepository $artistRepository,
        private IPageRepository $pageRepository,
    ) {}

    // Validates one new admin event form state. //
    public function validate(AdminEventFormInput $input, AdminEventFormOptions $options, EventType $eventType, ?int $eventId = null): AdminEventFormErrors
    {
        return new AdminEventFormErrors(
            title: $this->titleError($input, $eventId),
            heroImage: $this->imageError($input->heroImageUpload, 'card image'),
            promoVideoUrl: $this->videoError($input->promoVideoUpload),
            promoVideoThumbnail: $this->imageError($input->promoVideoThumbnailUpload, 'promo thumbnail'),
            sessions: $this->sessionErrors($input->sessions, $options, $eventType),
            media: $this->mediaErrors($input->media),
        );
    }

    // Resolves the event title and slug validation message. //
    private function titleError(AdminEventFormInput $input, ?int $eventId): string
    {
        if ($input->title === '') {
            return 'Please enter the event title.';
        }

        if ($input->derivedSlug() === '') {
            return 'The event title must contain letters or numbers so the slug can be generated.';
        }

        return $this->slugError($input->derivedSlug(), $eventId);
    }

    // Resolves one slug collision message for event save actions. //
    private function slugError(string $slug, ?int $eventId): string
    {
        $event = $this->eventRepository->findBySlug($slug);

        if ($event !== null && $event->id !== $eventId) {
            return 'An event with this title already exists. Please choose a different title.';
        }

        if ($this->artistRepository->findBySlug($slug) !== null) {
            return 'This event title generates a slug already used by an artist. Please choose a different title.';
        }

        $page = $this->pageRepository->findBySlug($slug);

        if ($page !== null && $page->event_id !== $eventId) {
            return 'This event title generates a slug already used by another page. Please choose a different title.';
        }

        return '';
    }

    // Validates one uploaded image file. //
    private function imageError(AdminUploadedFile $file, string $label): string
    {
        return !$file->isUploaded() ? '' : $this->uploadError($file, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'], $label);
    }

    // Validates one uploaded event video file. //
    private function videoError(AdminUploadedFile $file): string
    {
        return !$file->isUploaded() ? '' : $this->uploadError($file, ['video/mp4', 'video/webm', 'video/ogg'], 'promo video');
    }

    // Resolves one upload validation message from the allowed mime list. //
    private function uploadError(AdminUploadedFile $file, array $allowedTypes, string $label): string
    {
        if (!in_array($file->type, $allowedTypes, true)) {
            return 'Please upload a valid ' . $label . ' file.';
        }

        return '';
    }

    /**
     * @param array<int, \App\Models\Admin\Event\AdminEventMediaInput> $media
     * @return array<string, string>
     */
    // Validates the fixed detail-page media uploads. //
    private function mediaErrors(array $media): array
    {
        $errors = [];

        foreach ($media as $slot) {
            $message = $this->imageError($slot->upload, strtolower($slot->label));

            if ($message !== '') {
                $errors[$slot->imageType] = $message;
            }
        }

        return $errors;
    }

    /**
     * @param AdminEventSessionInput[] $sessions
     * @return array<string, string>
     */
    // Validates the session rows and ticket price rows for one event. //
    private function sessionErrors(array $sessions, AdminEventFormOptions $options, EventType $eventType): array
    {
        $errors = [];
        $locationIds = array_map(static fn($item): int => $item->id, $options->locations);
        $hallIds = array_map(static fn($item): int => $item->id ?? 0, $options->halls);
        $ticketTypeIds = array_map(static fn($item): int => $item->id ?? 0, $options->ticketTypes);
        $artistIds = array_map(static fn($item): int => $item->id ?? 0, $options->danceArtists);

        foreach ($sessions as $index => $session) {
            if (!$session->isEmpty()) {
                $this->validateSession($errors, (string) $index, $session, $locationIds, $hallIds, $ticketTypeIds, $artistIds, $eventType);
            }
        }

        return $errors;
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $locationIds
     * @param int[] $hallIds
     * @param int[] $ticketTypeIds
     * @param int[] $artistIds
     */
    // Validates one submitted session row. //
    private function validateSession(array &$errors, string $prefix, AdminEventSessionInput $session, array $locationIds, array $hallIds, array $ticketTypeIds, array $artistIds, EventType $eventType): void
    {
        $this->locationSessionError($errors, $prefix, $session, $locationIds);
        $this->hallSessionError($errors, $prefix, $session, $hallIds);
        $this->timeSessionError($errors, $prefix, $session);
        $this->seatSessionError($errors, $prefix, $session);
        $this->artistSessionError($errors, $prefix, $session, $artistIds, $eventType);
        $this->ticketPriceSessionError($errors, $prefix, $session->ticketPrices, $ticketTypeIds);
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $locationIds
     */
    // Validates the selected location field. //
    private function locationSessionError(array &$errors, string $prefix, AdminEventSessionInput $session, array $locationIds): void
    {
        if ($session->locationId === '') {
            $errors[$prefix . '.location_id'] = 'Please choose the session location.';
        } elseif (!ctype_digit($session->locationId) || !in_array((int) $session->locationId, $locationIds, true)) {
            $errors[$prefix . '.location_id'] = 'The selected session location could not be found.';
        }
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $hallIds
     */
    // Validates the selected hall field. //
    private function hallSessionError(array &$errors, string $prefix, AdminEventSessionInput $session, array $hallIds): void
    {
        if ($session->hallId !== '' && (!ctype_digit($session->hallId) || !in_array((int) $session->hallId, $hallIds, true))) {
            $errors[$prefix . '.hall_id'] = 'The selected hall could not be found.';
        }
    }

    /**
     * @param array<string, string> $errors
     */
    // Validates the session date and time fields. //
    private function timeSessionError(array &$errors, string $prefix, AdminEventSessionInput $session): void
    {
        if (!$this->isDate($session->sessionDate)) {
            $errors[$prefix . '.session_date'] = 'Please enter a valid session date.';
        }

        if (!$this->isTime($session->startTime)) {
            $errors[$prefix . '.start_time'] = 'Please enter a valid session start time.';
        }

        if (!$this->isTime($session->endTime)) {
            $errors[$prefix . '.end_time'] = 'Please enter a valid session end time.';
        }

        if ($this->isTime($session->startTime) && $this->isTime($session->endTime) && $session->endTime <= $session->startTime) {
            $errors[$prefix . '.end_time'] = 'The session end time must be later than the start time.';
        }
    }

    /**
     * @param array<string, string> $errors
     */
    // Validates the seat limit fields. //
    private function seatSessionError(array &$errors, string $prefix, AdminEventSessionInput $session): void
    {
        if ($session->totalSeats === '' || !ctype_digit($session->totalSeats) || (int) $session->totalSeats <= 0) {
            $errors[$prefix . '.total_seats'] = 'Please enter a seat limit greater than zero.';
        }

        if ($session->availableSeats !== '' && (!ctype_digit($session->availableSeats) || (int) $session->availableSeats < 0)) {
            $errors[$prefix . '.available_seats'] = 'Available seats must be a whole number.';
        }

        if ($session->availableSeats !== '' && ctype_digit($session->totalSeats) && ctype_digit($session->availableSeats) && (int) $session->availableSeats > (int) $session->totalSeats) {
            $errors[$prefix . '.available_seats'] = 'Available seats cannot be greater than the total seat limit.';
        }
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $artistIds
     */
    // Validates the dance session artist selection. //
    private function artistSessionError(array &$errors, string $prefix, AdminEventSessionInput $session, array $artistIds, EventType $eventType): void
    {
        if ($eventType !== EventType::Dance) {
            return;
        }

        if ($session->artistIds === []) {
            $errors[$prefix . '.artist_ids'] = 'Please select at least one dance artist for this session.';
        }

        foreach ($session->artistIds as $artistId) {
            if (!in_array($artistId, $artistIds, true)) {
                $errors[$prefix . '.artist_ids'] = 'One of the selected dance artists could not be found.';
            }
        }
    }

    /**
     * @param array<string, string> $errors
     * @param AdminEventTicketPriceInput[] $prices
     * @param int[] $ticketTypeIds
     */
    // Validates the ticket price rows for one session. //
    private function ticketPriceSessionError(array &$errors, string $prefix, array $prices, array $ticketTypeIds): void
    {
        if ($this->pricesAreEmpty($prices)) {
            $errors[$prefix . '.ticket_prices'] = 'Please enter at least one ticket price for the session.';
        }

        foreach ($prices as $index => $price) {
            $this->validatePrice($errors, $prefix . '.ticket_prices.' . $index, $price, $ticketTypeIds);
        }
    }

    /**
     * @param AdminEventTicketPriceInput[] $prices
     */
    // Detects whether all ticket price rows are blank. //
    private function pricesAreEmpty(array $prices): bool
    {
        foreach ($prices as $price) {
            if ($price->price !== '' || $price->discount !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $ticketTypeIds
     */
    // Validates one ticket price row. //
    private function validatePrice(array &$errors, string $prefix, AdminEventTicketPriceInput $price, array $ticketTypeIds): void
    {
        if (!in_array($price->ticketTypeId, $ticketTypeIds, true)) {
            $errors[$prefix . '.ticket_type_id'] = 'The selected ticket type could not be found.';
        }

        if ($price->price !== '' && !$this->isMoney($price->price)) {
            $errors[$prefix . '.price'] = 'Please enter a valid ticket price.';
        }

        if ($price->discount !== '' && !$this->isMoney($price->discount)) {
            $errors[$prefix . '.discount'] = 'Please enter a valid ticket discount.';
        }

        if ($this->isMoney($price->price) && $this->isMoney($price->discount) && (float) $price->discount > (float) $price->price) {
            $errors[$prefix . '.discount'] = 'The discount cannot be greater than the base ticket price.';
        }
    }

    // Checks one date string. //
    private function isDate(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1 && strtotime($value) !== false;
    }

    // Checks one HH:MM time string. //
    private function isTime(string $value): bool
    {
        return preg_match('/^\d{2}:\d{2}$/', $value) === 1;
    }

    // Checks one money field. //
    private function isMoney(string $value): bool
    {
        return preg_match('/^\d+(\.\d{1,2})?$/', $value) === 1;
    }
}
