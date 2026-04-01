<?php

namespace App\Services\Cms\Event;

use App\Enum\EventType;
use App\Mappers\CmsMapper\CmsEventMediaMapper;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventMediaSlotInput;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Services\Artist\IArtistService;
use App\Services\Event\IEventService;

final class CmsEventValidator implements ICmsEventValidator
{
    public function __construct(
        private IEventService $eventService,
        private IEventTypeRepository $eventTypeRepository,
        private ILocationRepository $locationRepository,
        private IHallRepository $hallRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private IArtistService $artistService,
        private IPageRepository $pageRepository,
        private CmsEventMediaMapper $mediaMapper,
    ) {}

    // Validates the typed CMS event form input with the event media mapper and shared DB rules.
    public function validate(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors
    {
        $eventTypeError = '';
        $titleError = '';
        $heroImageError = $this->mediaMapper->validateImageUpload($input->heroImageUpload, 'card image');
        $promoVideoError = $this->mediaMapper->validateVideoUpload($input->promoVideoUpload, 'promo video');
        $promoThumbnailError = $this->mediaMapper->validateImageUpload($input->promoVideoThumbnailUpload, 'promo video thumbnail');

        if ($input->eventTypeId === null) {
            $eventTypeError = 'Please choose the event type for this event.';
        } elseif ($this->eventTypeRepository->findById($input->eventTypeId) === null) {
            $eventTypeError = 'The selected event type could not be found.';
        }

        if ($input->title === '') {
            $titleError = 'Please enter the event title.';
        } elseif ($input->derivedSlug() === '') {
            $titleError = 'The event title must contain letters or numbers so the slug can be generated.';
        } else {
            $slug = $input->derivedSlug();
            $existingEvent = $this->eventService->findBySlug($slug);

            if ($existingEvent !== null && $existingEvent->id !== $eventId) {
                $titleError = 'An event with this title already exists. Please choose a different title.';
            } elseif ($this->artistService->findBySlug($slug) !== null) {
                $titleError = 'This event title generates a slug already used by an artist. Please choose a different title.';
            } else {
                $existingPage = $this->pageRepository->findBySlug($slug);

                if ($existingPage !== null && $existingPage->event_id !== $eventId) {
                    $titleError = 'This event title generates a slug already used by another page. Please choose a different title.';
                }
            }
        }

        return new CmsEventFormErrors(
            eventTypeId: $eventTypeError,
            title: $titleError,
            heroImage: $heroImageError,
            promoVideoUrl: $promoVideoError,
            promoVideoThumbnail: $promoThumbnailError,
            sessions: $this->validateSessions($input->sessions, $input->eventTypeId),
            passes: $this->validatePasses($input->passes),
            mediaSlots: $this->validateMediaSlots($input->mediaSlots),
        );
    }

    /**
     * @param CmsEventSessionFormInput[] $sessions
     * @return array<string, string>
     */
    // Validates the nested CMS session rows and ticket prices for one event form submit.
    private function validateSessions(array $sessions, ?int $eventTypeId): array
    {
        $errors = [];
        $validLocationIds = $this->validLocationIds();
        $validHallIds = $this->validHallIds();
        $validTicketTypeIds = $this->validTicketTypeIds();
        $validDanceArtistIds = $this->validDanceArtistIds();
        $requiresDanceArtists = $eventTypeId === EventType::Dance->id();

        foreach ($sessions as $sessionIndex => $session) {
            if ($session->isEmpty()) {
                continue;
            }

            $prefix = (string) $sessionIndex;
            $totalSeats = null;
            $availableSeats = null;

            if ($session->locationId === '') {
                $errors[$prefix . '.location_id'] = 'Please choose the session location.';
            } elseif (!ctype_digit($session->locationId) || !in_array((int) $session->locationId, $validLocationIds, true)) {
                $errors[$prefix . '.location_id'] = 'The selected session location could not be found.';
            }

            if ($session->hallId !== '' && (!ctype_digit($session->hallId) || !in_array((int) $session->hallId, $validHallIds, true))) {
                $errors[$prefix . '.hall_id'] = 'The selected hall could not be found.';
            }

            if (!$this->isValidDate($session->sessionDate)) {
                $errors[$prefix . '.session_date'] = 'Please enter a valid session date.';
            }

            if (!$this->isValidTime($session->startTime)) {
                $errors[$prefix . '.start_time'] = 'Please enter a valid session start time.';
            }

            if (!$this->isValidTime($session->endTime)) {
                $errors[$prefix . '.end_time'] = 'Please enter a valid session end time.';
            }

            if ($this->isValidTime($session->startTime) && $this->isValidTime($session->endTime) && $session->endTime <= $session->startTime) {
                $errors[$prefix . '.end_time'] = 'The session end time must be later than the start time.';
            }

            if ($session->totalSeats === '' || !ctype_digit($session->totalSeats) || (int) $session->totalSeats <= 0) {
                $errors[$prefix . '.total_seats'] = 'Please enter a seat limit greater than zero.';
            } else {
                $totalSeats = (int) $session->totalSeats;
            }

            if ($session->availableSeats !== '') {
                if (!ctype_digit($session->availableSeats)) {
                    $errors[$prefix . '.available_seats'] = 'Available seats must be a whole number.';
                } else {
                    $availableSeats = (int) $session->availableSeats;
                    if ($availableSeats < 0) {
                        $errors[$prefix . '.available_seats'] = 'Available seats cannot be negative.';
                    } elseif ($totalSeats !== null && $availableSeats > $totalSeats) {
                        $errors[$prefix . '.available_seats'] = 'Available seats cannot be greater than the total seat limit.';
                    }
                }
            }

            if ($requiresDanceArtists && $session->artistIds === []) {
                $errors[$prefix . '.artist_ids'] = 'Please select at least one dance artist for this session.';
            }

            foreach ($session->artistIds as $artistId) {
                if (!in_array($artistId, $validDanceArtistIds, true)) {
                    $errors[$prefix . '.artist_ids'] = 'One of the selected dance artists could not be found.';
                    break;
                }
            }

            if ($this->ticketPricesAreEmpty($session->ticketPrices)) {
                $errors[$prefix . '.ticket_prices'] = 'Please enter at least one ticket price for the session.';
            }

            foreach ($session->ticketPrices as $priceIndex => $ticketPrice) {
                $this->validateTicketPrice($errors, $prefix, $priceIndex, $ticketPrice, $validTicketTypeIds);
            }
        }

        return $errors;
    }

    /**
     * @param CmsEventPassFormInput[] $passes
     * @return array<string, string>
     */
    // Validates the nested CMS festival-pass rows for the shared event-type editor.
    private function validatePasses(array $passes): array
    {
        $errors = [];

        foreach ($passes as $passIndex => $festivalPass) {
            if ($festivalPass->isEmpty()) {
                continue;
            }

            $prefix = (string) $passIndex;
            $imageError = $this->mediaMapper->validateImageUpload($festivalPass->imageUpload, 'festival pass image');

            if ($festivalPass->title === '') {
                $errors[$prefix . '.title'] = 'Please enter the pass title.';
            }

            if ($festivalPass->price === '' || !$this->isValidDecimal($festivalPass->price) || (float) $festivalPass->price < 0) {
                $errors[$prefix . '.price'] = 'Please enter a valid pass price.';
            }

            if ($imageError !== '') {
                $errors[$prefix . '.image_upload'] = $imageError;
            }

            if ($festivalPass->sortOrder !== '' && !$this->isIntegerString($festivalPass->sortOrder)) {
                $errors[$prefix . '.sort_order'] = 'Sort order must be a whole number.';
            }
        }

        return $errors;
    }

    /**
     * @param CmsEventMediaSlotInput[] $mediaSlots
     * @return array<string, string>
     */
    // Validates the template-specific event media slot uploads.
    private function validateMediaSlots(array $mediaSlots): array
    {
        $errors = [];

        foreach ($mediaSlots as $mediaSlot) {
            $message = $this->mediaMapper->validateImageUpload($mediaSlot->upload, str_replace('_', ' ', $mediaSlot->imageType));

            if ($message !== '') {
                $errors[$mediaSlot->imageType] = $message;
            }
        }

        return $errors;
    }

    /**
     * @param array<string, string> $errors
     * @param int[] $validTicketTypeIds
     */
    // Validates one nested CMS ticket-price row for a submitted session.
    private function validateTicketPrice(array &$errors, string $sessionPrefix, int $priceIndex, CmsEventTicketPriceFormInput $ticketPrice, array $validTicketTypeIds): void
    {
        $prefix = $sessionPrefix . '.ticket_prices.' . $priceIndex;

        if ($ticketPrice->ticketTypeId === null || !in_array($ticketPrice->ticketTypeId, $validTicketTypeIds, true)) {
            $errors[$prefix . '.ticket_type_id'] = 'The selected ticket type could not be found.';
            return;
        }

        if ($ticketPrice->isEmpty()) {
            return;
        }

        if ($ticketPrice->price === '' || !$this->isValidDecimal($ticketPrice->price) || (float) $ticketPrice->price < 0) {
            $errors[$prefix . '.price'] = 'Please enter a valid ticket price.';
        }

        if ($ticketPrice->discount !== '' && (!$this->isValidDecimal($ticketPrice->discount) || (float) $ticketPrice->discount < 0)) {
            $errors[$prefix . '.discount'] = 'Please enter a valid ticket discount.';
        }

        if ($ticketPrice->price !== '' && $ticketPrice->discount !== '' && $this->isValidDecimal($ticketPrice->price) && $this->isValidDecimal($ticketPrice->discount) && (float) $ticketPrice->discount > (float) $ticketPrice->price) {
            $errors[$prefix . '.discount'] = 'The discount cannot be greater than the base ticket price.';
        }
    }

    /**
     * @param CmsEventTicketPriceFormInput[] $ticketPrices
     */
    // Detects whether every nested session price row is still blank.
    private function ticketPricesAreEmpty(array $ticketPrices): bool
    {
        foreach ($ticketPrices as $ticketPrice) {
            if (!$ticketPrice->isEmpty()) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return int[]
     */
    // Builds the shared location-id lookup used by the CMS session validator.
    private function validLocationIds(): array
    {
        return array_values(array_map(
            static fn($location): int => (int) $location->id,
            $this->locationRepository->findAll(),
        ));
    }

    /**
     * @return int[]
     */
    // Builds the shared hall-id lookup used by the CMS session validator.
    private function validHallIds(): array
    {
        return array_values(array_map(
            static fn($hall): int => (int) $hall->id,
            $this->hallRepository->findAll(),
        ));
    }

    /**
     * @return int[]
     */
    // Builds the shared ticket-type lookup used by the CMS pricing validator.
    private function validTicketTypeIds(): array
    {
        return array_values(array_filter(array_map(
            static fn($ticketType): ?int => $ticketType->id,
            $this->ticketTypeRepository->findAll(),
        )));
    }

    /**
     * @return int[]
     */
    // Builds the dance-artist lookup used by the dance session validator.
    private function validDanceArtistIds(): array
    {
        return array_values(array_filter(array_map(
            static fn($artist): ?int => $artist->id,
            $this->artistService->findForDanceCms(),
        )));
    }

    // Checks whether the provided value is a valid calendar date for the CMS session form.
    private function isValidDate(string $value): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) === 1 && strtotime($value) !== false;
    }

    // Checks whether the provided value is a valid HH:MM time string for the CMS session form.
    private function isValidTime(string $value): bool
    {
        return preg_match('/^\d{2}:\d{2}$/', $value) === 1;
    }

    // Checks whether the provided value is a valid decimal number for CMS money fields.
    private function isValidDecimal(string $value): bool
    {
        return preg_match('/^\d+(\.\d{1,2})?$/', $value) === 1;
    }

    // Checks whether the provided value is a whole-number string for CMS ordering fields.
    private function isIntegerString(string $value): bool
    {
        return preg_match('/^-?\d+$/', $value) === 1;
    }
}
