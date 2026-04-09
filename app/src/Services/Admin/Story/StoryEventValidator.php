<?php

namespace App\Services\Admin\Story;

use App\Models\Admin\Story\StoryEventFormErrors;
use App\Models\Admin\Story\StoryEventFormInput;
use App\Models\Admin\Story\StoryEventFormOptions;
use App\Models\Admin\Story\StoryEventSessionInput;
use App\Models\Admin\Story\StoryEventTicketPriceInput;

final class StoryEventValidator
{
    public function validate(StoryEventFormInput $input, StoryEventFormOptions $options): StoryEventFormErrors
    {
        return new StoryEventFormErrors(
            title: $this->titleError($input),
            description: $this->descriptionError($input),
            heroImage: $this->heroImageError($input),
            sessions: $this->sessionErrors($input->sessions, $options),
        );
    }

    private function titleError(StoryEventFormInput $input): string
    {
        return trim($input->title) === '' ? 'Please enter the Story title.' : '';
    }

    private function descriptionError(StoryEventFormInput $input): string
    {
        return trim($input->description) === '' ? 'Please enter the Story description.' : '';
    }

    private function heroImageError(StoryEventFormInput $input): string
    {
        return $input->heroImage === '' && !$input->heroImageUpload->isUploaded() ? 'Please upload the Story card image.' : '';
    }

    /**
     * @param StoryEventSessionInput[] $sessions
     * @return array<string, string>
     */
    private function sessionErrors(array $sessions, StoryEventFormOptions $options): array
    {
        $errors = [];
        $locationIds = array_map(static fn($location): int => (int) ($location->id ?? 0), $options->locations);
        $ticketTypeIds = array_map(static fn($type): int => (int) ($type->id ?? 0), $options->ticketTypes);

        foreach ($sessions as $index => $session) {
            if ($session->isEmpty()) { continue; }
            $this->validateSession($errors, (string) $index, $session, $locationIds, $ticketTypeIds);
        }

        return $errors;
    }

    /**
     * @param int[] $locationIds
     * @param int[] $ticketTypeIds
     * @param array<string, string> $errors
     */
    private function validateSession(array &$errors, string $prefix, StoryEventSessionInput $session, array $locationIds, array $ticketTypeIds): void
    {
        $this->validateLocation($errors, $prefix, $session, $locationIds);
        $this->validateDateAndTime($errors, $prefix, $session);
        $this->validateSeats($errors, $prefix, $session);
        $this->validatePrices($errors, $prefix, $session->ticketPrices, $ticketTypeIds);
    }

    /**
     * @param int[] $locationIds
     * @param array<string, string> $errors
     */
    private function validateLocation(array &$errors, string $prefix, StoryEventSessionInput $session, array $locationIds): void
    {
        if ($session->locationId === '') { $errors[$prefix . '.location_id'] = 'Please choose the Story location.'; return; }
        if (!ctype_digit($session->locationId) || !in_array((int) $session->locationId, $locationIds, true)) { $errors[$prefix . '.location_id'] = 'The selected Story location could not be found.'; }
    }

    /**
     * @param array<string, string> $errors
     */
    private function validateDateAndTime(array &$errors, string $prefix, StoryEventSessionInput $session): void
    {
        if ($session->sessionDate === '') { $errors[$prefix . '.session_date'] = 'Please choose the Story session date.'; }
        if ($session->startTime === '') { $errors[$prefix . '.start_time'] = 'Please choose the Story start time.'; }
        if ($session->endTime === '') { $errors[$prefix . '.end_time'] = 'Please choose the Story end time.'; }
        if ($session->startTime !== '' && $session->endTime !== '' && $session->startTime >= $session->endTime) { $errors[$prefix . '.end_time'] = 'The Story end time must be after the start time.'; }
    }

    /**
     * @param array<string, string> $errors
     */
    private function validateSeats(array &$errors, string $prefix, StoryEventSessionInput $session): void
    {
        if ($session->totalSeats === '' || !ctype_digit($session->totalSeats) || (int) $session->totalSeats <= 0) { $errors[$prefix . '.total_seats'] = 'Enter a valid total seat count.'; }
        if ($session->availableSeats !== '' && (!ctype_digit($session->availableSeats) || (int) $session->availableSeats < 0)) { $errors[$prefix . '.available_seats'] = 'Enter a valid available seat count.'; }
        if ($session->availableSeats !== '' && ctype_digit($session->totalSeats) && (int) $session->availableSeats > (int) $session->totalSeats) { $errors[$prefix . '.available_seats'] = 'Available seats cannot be higher than total seats.'; }
    }

    /**
     * @param StoryEventTicketPriceInput[] $prices
     * @param int[] $ticketTypeIds
     * @param array<string, string> $errors
     */
    private function validatePrices(array &$errors, string $prefix, array $prices, array $ticketTypeIds): void
    {
        foreach ($prices as $index => $price) {
            if ($price->price === '' && $price->discount === '') { continue; }
            if (!in_array($price->ticketTypeId, $ticketTypeIds, true)) { $errors[$prefix . '.ticket_prices'] = 'One Story ticket type could not be found.'; }
            $this->validatePrice($errors, $prefix . '.ticket_prices.' . $index, $price);
        }
    }

    /**
     * @param array<string, string> $errors
     */
    private function validatePrice(array &$errors, string $prefix, StoryEventTicketPriceInput $price): void
    {
        if ($price->price === '' || !is_numeric($price->price) || (float) $price->price < 0) { $errors[$prefix . '.price'] = 'Enter a valid Story ticket price.'; }
        if ($price->discount !== '' && (!is_numeric($price->discount) || (float) $price->discount < 0)) { $errors[$prefix . '.discount'] = 'Enter a valid Story ticket discount.'; }
    }
}
