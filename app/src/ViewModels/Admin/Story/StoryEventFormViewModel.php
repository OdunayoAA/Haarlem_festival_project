<?php

namespace App\ViewModels\Admin\Story;

use App\Models\Admin\Story\StoryEventFormErrors;
use App\Models\Admin\Story\StoryEventFormState;
use App\Models\Admin\Story\StoryEventSessionInput;
use App\Models\Admin\Story\StoryEventTicketPriceInput;
use App\Models\Database\Venue\Location;
use App\Services\Admin\Support\PublicAssetPath;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class StoryEventFormViewModel
{
    /**
     * @param StoryEventSessionViewModel[] $sessions
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $title,
        public readonly string $description,
        public readonly string $heroImage,
        public readonly string $heroImagePreview,
        public readonly string $derivedSlug,
        public readonly string $indexUrl,
        public readonly string $deleteAction,
        public readonly string $detailEditUrl,
        public readonly string $formError,
        public readonly string $titleError,
        public readonly string $descriptionError,
        public readonly string $heroImageError,
        public readonly array $sessions,
        public readonly StoryEventSessionViewModel $emptySession,
    ) {}

    public static function fromState(StoryEventFormState $state): self
    {
        $id = $state->id;
        return new self(
            id: $id,
            heading: $id === null ? 'Create Story Event' : 'Edit ' . $state->input->title,
            formAction: $id === null ? '/admin/story/events/store' : '/admin/story/events/' . $id . '/update',
            title: $state->input->title,
            description: $state->input->description,
            heroImage: $state->input->heroImage,
            heroImagePreview: PublicAssetPath::resolve($state->input->heroImage),
            derivedSlug: $state->input->derivedSlug(),
            indexUrl: '/admin/story/events',
            deleteAction: $id === null ? '' : '/admin/story/events/' . $id . '/delete',
            detailEditUrl: $id === null ? '' : '/admin/story/events/' . $id . '/page',
            formError: $state->errors->form,
            titleError: $state->errors->title,
            descriptionError: $state->errors->description,
            heroImageError: $state->errors->heroImage,
            sessions: self::sessions($state),
            emptySession: self::emptySession($state),
        );
    }

    /**
     * @return StoryEventSessionViewModel[]
     */
    private static function sessions(StoryEventFormState $state): array
    {
        $items = $state->input->sessions === [] ? [self::blankSession($state)] : $state->input->sessions;
        return array_map(fn(StoryEventSessionInput $item, int $index): StoryEventSessionViewModel => self::session($state, $item, $index), $items, array_keys($items));
    }

    private static function emptySession(StoryEventFormState $state): StoryEventSessionViewModel
    {
        return self::session($state, self::blankSession($state), -1);
    }

    private static function blankSession(StoryEventFormState $state): StoryEventSessionInput
    {
        $prices = array_map(static fn($type): StoryEventTicketPriceInput => new StoryEventTicketPriceInput((int) ($type->id ?? 0), $type->name, '', ''), $state->options->ticketTypes);
        return new StoryEventSessionInput(null, '', '', '', '', '', '', '', '', $prices);
    }

    private static function session(StoryEventFormState $state, StoryEventSessionInput $item, int $index): StoryEventSessionViewModel
    {
        $errors = $state->errors;
        return new StoryEventSessionViewModel(
            id: $item->id !== null ? (string) $item->id : '',
            locationId: $item->locationId,
            sessionDate: $item->sessionDate,
            startTime: $item->startTime,
            endTime: $item->endTime,
            language: $item->language,
            totalSeats: $item->totalSeats,
            availableSeats: $item->availableSeats,
            remarks: $item->remarks,
            locationError: $errors->sessionError($index . '.location_id'),
            sessionDateError: $errors->sessionError($index . '.session_date'),
            startTimeError: $errors->sessionError($index . '.start_time'),
            endTimeError: $errors->sessionError($index . '.end_time'),
            totalSeatsError: $errors->sessionError($index . '.total_seats'),
            availableSeatsError: $errors->sessionError($index . '.available_seats'),
            ticketPricesError: $errors->sessionError($index . '.ticket_prices'),
            locationOptions: self::locationOptions($state->options->locations, $item->locationId),
            ticketPrices: self::ticketPrices($item->ticketPrices, $errors, $index),
        );
    }

    /**
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    private static function locationOptions(array $locations, string $selected): array
    {
        $options = [new AdminSelectOptionViewModel('', 'Choose location')];

        foreach ($locations as $location) {
            $label = trim($location->name . ' - ' . $location->fullAddress(), ' -');
            $options[] = new AdminSelectOptionViewModel((string) ($location->id ?? 0), $label, (string) ($location->id ?? 0) === $selected);
        }

        return $options;
    }

    /**
     * @param StoryEventTicketPriceInput[] $prices
     * @return StoryEventTicketPriceViewModel[]
     */
    private static function ticketPrices(array $prices, StoryEventFormErrors $errors, int $sessionIndex): array
    {
        return array_map(
            static fn(StoryEventTicketPriceInput $price, int $priceIndex): StoryEventTicketPriceViewModel => new StoryEventTicketPriceViewModel((string) $price->ticketTypeId, $price->ticketTypeName, $price->price, $price->discount, $errors->sessionError($sessionIndex . '.ticket_prices.' . $priceIndex . '.price'), $errors->sessionError($sessionIndex . '.ticket_prices.' . $priceIndex . '.discount')),
            $prices,
            array_keys($prices),
        );
    }
}
