<?php

namespace App\ViewModels\Admin\Events;

use App\Enum\EventType;
use App\Models\Admin\Event\AdminEventFormErrors;
use App\Models\Admin\Event\AdminEventFormInput;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Models\Database\Venue\Hall;
use App\Models\Database\Venue\Location;
use App\Services\Admin\Support\PublicAssetPath;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class EventFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param EventTypeTemplateViewModel[] $eventTypeTemplates
     * @param AdminSelectOptionViewModel[] $locationOptions
     * @param AdminSelectOptionViewModel[] $hallOptions
     * @param EventSessionViewModel[] $sessions
     * @param EventMediaGroupViewModel[] $mediaGroups
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $eventTypeId,
        public readonly string $title,
        public readonly string $description,
        public readonly string $heroImage,
        public readonly string $promoVideoUrl,
        public readonly string $promoVideoThumbnail,
        public readonly string $derivedSlug,
        public readonly string $eventTypeLabel,
        public readonly string $descriptionHelp,
        public readonly string $cardImageLabel,
        public readonly string $cardImageHelp,
        public readonly bool $showPromoVideoFields,
        public readonly string $promoVideoHelp,
        public readonly string $promoVideoThumbnailHelp,
        public readonly bool $showEventTypeSelector,
        public readonly bool $showDanceArtistPicker,
        public readonly string $detailEditUrl,
        public readonly string $indexUrl,
        public readonly string $deleteAction,
        public readonly string $formError,
        public readonly string $eventTypeError,
        public readonly string $titleError,
        public readonly string $descriptionError,
        public readonly string $heroImageError,
        public readonly string $promoVideoUrlError,
        public readonly string $promoVideoThumbnailError,
        public readonly array $eventTypeOptions,
        public readonly array $eventTypeTemplates,
        public readonly array $locationOptions,
        public readonly array $hallOptions,
        public readonly array $sessions,
        public readonly EventSessionViewModel $emptySession,
        public readonly array $mediaGroups,
    ) {}

    // Builds the event form viewmodel from the new typed admin state. //
    public static function fromFormState(AdminEventFormState $state): self
    {
        $id = $state->id;
        $heading = $id === null ? 'Create ' . $state->eventType->value . ' Event' : 'Edit ' . $state->input->title;
        $formAction = $id === null ? self::routeBase($state->eventType) . '/store' : self::routeBase($state->eventType) . '/' . $id . '/update';

        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            eventTypeId: (string) $state->eventType->id(),
            title: $state->input->title,
            description: $state->input->description,
            heroImage: $state->input->heroImage,
            promoVideoUrl: $state->input->promoVideoUrl,
            promoVideoThumbnail: $state->input->promoVideoThumbnail,
            derivedSlug: $state->input->derivedSlug(),
            eventTypeLabel: $state->eventType->value,
            descriptionHelp: self::descriptionHelp($state->eventType),
            cardImageLabel: self::cardImageLabel($state->eventType),
            cardImageHelp: self::cardImageHelp($state->eventType),
            showPromoVideoFields: $state->eventType === EventType::Jazz,
            promoVideoHelp: 'This video appears in the Jazz detail hero.',
            promoVideoThumbnailHelp: 'This thumbnail appears before the Jazz promo video starts playing.',
            showEventTypeSelector: false,
            showDanceArtistPicker: $state->eventType === EventType::Dance,
            detailEditUrl: self::detailEditUrl($state->eventType, $id),
            indexUrl: self::routeBase($state->eventType),
            deleteAction: $id === null ? '' : self::routeBase($state->eventType) . '/' . $id . '/delete',
            formError: $state->errors->form,
            eventTypeError: '',
            titleError: $state->errors->title,
            descriptionError: $state->errors->description,
            heroImageError: $state->errors->heroImage,
            promoVideoUrlError: $state->errors->promoVideoUrl,
            promoVideoThumbnailError: $state->errors->promoVideoThumbnail,
            eventTypeOptions: [],
            eventTypeTemplates: [],
            locationOptions: self::locationOptions($state->options->locations),
            hallOptions: self::hallOptions($state->options->halls, $state->options->locations),
            sessions: self::sessions($state),
            emptySession: self::emptySession($state),
            mediaGroups: self::mediaGroups($state),
        );
    }

    // Resolves the domain route base for one event type. //
    private static function routeBase(EventType $eventType): string
    {
        return '/admin/' . ($eventType === EventType::Stories ? 'story' : strtolower($eventType->value)) . '/events';
    }

    // Resolves the description help for the selected domain event type. //
    private static function descriptionHelp(EventType $eventType): string
    {
        return match ($eventType) {
            EventType::Jazz => 'This description appears in the Jazz detail hero and the Jazz landing cards.',
            EventType::Stories => 'This description appears on Story landing cards and in the Story schedule.',
            EventType::Yummy => 'This description supports the restaurant card summary and the public event overview.',
            EventType::History => 'This description feeds the History landing cards and overview copy.',
            EventType::Dance => 'This description supports the dance program card. Dance artist detail content stays in the Dance artist CMS.',
        };
    }

    // Resolves the main image label for the selected event type. //
    private static function cardImageLabel(EventType $eventType): string
    {
        return match ($eventType) {
            EventType::Stories => 'Story Card Image',
            EventType::Yummy => 'Restaurant Card Image',
            EventType::History => 'History Card Image',
            default => 'Card Image',
        };
    }

    // Resolves the main image help text for the selected event type. //
    private static function cardImageHelp(EventType $eventType): string
    {
        return match ($eventType) {
            EventType::Jazz => 'This image feeds the Jazz landing cards and acts as the fallback when no Jazz detail hero image is uploaded.',
            EventType::Stories => 'This image feeds the Story landing cards and the Story schedule cards.',
            EventType::Yummy => 'This image feeds the Yummy restaurant cards on the public landing page.',
            EventType::History => 'This image feeds the History landing cards and the map location previews.',
            default => 'This image feeds the public landing and card views for this event.',
        };
    }

    /**
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the location dropdown options. //
    private static function locationOptions(array $locations): array
    {
        $options = [new AdminSelectOptionViewModel('', 'Choose location')];

        foreach ($locations as $location) {
            $label = $location->name;
            $address = trim($location->fullAddress());
            $options[] = new AdminSelectOptionViewModel((string) $location->id, $address === '' ? $label : $label . ' - ' . $address);
        }

        return $options;
    }

    /**
     * @param Hall[] $halls
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the hall dropdown options. //
    private static function hallOptions(array $halls, array $locations): array
    {
        $locationsById = [];

        foreach ($locations as $location) {
            $locationsById[$location->id] = $location->name;
        }

        $options = [new AdminSelectOptionViewModel('', 'Choose hall (optional)')];

        foreach ($halls as $hall) {
            $label = ($locationsById[$hall->location_id] ?? 'Location') . ' - ' . $hall->name;
            $options[] = new AdminSelectOptionViewModel((string) ($hall->id ?? 0), $hall->capacity > 0 ? $label . ' (capacity ' . $hall->capacity . ')' : $label);
        }

        return $options;
    }

    /**
     * @return EventSessionViewModel[]
     */
    // Builds the session cards for the form. //
    private static function sessions(AdminEventFormState $state): array
    {
        $items = $state->input->sessions === [] ? [self::blankSession($state)] : $state->input->sessions;
        return array_map(fn(AdminEventSessionInput $item, int $index): EventSessionViewModel => self::sessionViewModel($state, $item, $index), $items, array_keys($items));
    }

    // Builds the empty session card template. //
    private static function emptySession(AdminEventFormState $state): EventSessionViewModel
    {
        return self::sessionViewModel($state, self::blankSession($state), -1);
    }

    // Builds one blank session row from the DB-backed ticket types. //
    private static function blankSession(AdminEventFormState $state): AdminEventSessionInput
    {
        $prices = array_map(static fn($type): AdminEventTicketPriceInput => new AdminEventTicketPriceInput((int) ($type->id ?? 0), $type->name, '', ''), $state->options->ticketTypes);
        return new AdminEventSessionInput(null, '', '', '', '', '', '', '', '', '', $prices, []);
    }

    // Builds one session card viewmodel. //
    private static function sessionViewModel(AdminEventFormState $state, AdminEventSessionInput $item, int $index): EventSessionViewModel
    {
        $errors = $state->errors;
        return new EventSessionViewModel(
            id: $item->id !== null ? (string) $item->id : '',
            locationId: $item->locationId,
            hallId: $item->hallId,
            sessionDate: $item->sessionDate,
            startTime: $item->startTime,
            endTime: $item->endTime,
            language: $item->language,
            totalSeats: $item->totalSeats,
            availableSeats: $item->availableSeats,
            remarks: $item->remarks,
            danceArtistOptions: self::artistOptions($state, $item->artistIds),
            locationError: $errors->sessionError($index . '.location_id'),
            hallError: $errors->sessionError($index . '.hall_id'),
            sessionDateError: $errors->sessionError($index . '.session_date'),
            startTimeError: $errors->sessionError($index . '.start_time'),
            endTimeError: $errors->sessionError($index . '.end_time'),
            totalSeatsError: $errors->sessionError($index . '.total_seats'),
            availableSeatsError: $errors->sessionError($index . '.available_seats'),
            remarksError: '',
            danceArtistsError: $errors->sessionError($index . '.artist_ids'),
            ticketPricesError: $errors->sessionError($index . '.ticket_prices'),
            ticketPrices: self::ticketPrices($item->ticketPrices, $errors, $index),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the dance artist checkbox options. //
    private static function artistOptions(AdminEventFormState $state, array $selectedIds): array
    {
        return array_map(
            static fn($artist): AdminSelectOptionViewModel => new AdminSelectOptionViewModel((string) ($artist->id ?? 0), $artist->name, in_array((int) ($artist->id ?? 0), $selectedIds, true)),
            $state->options->danceArtists,
        );
    }

    /**
     * @param AdminEventTicketPriceInput[] $items
     * @return EventTicketPriceViewModel[]
     */
    // Builds the ticket price rows for one session. //
    private static function ticketPrices(array $items, AdminEventFormErrors $errors, int $sessionIndex): array
    {
        return array_map(
            static fn(AdminEventTicketPriceInput $item, int $priceIndex): EventTicketPriceViewModel => new EventTicketPriceViewModel(
                ticketTypeId: (string) $item->ticketTypeId,
                ticketTypeLabel: $item->ticketTypeName,
                price: $item->price,
                discount: $item->discount,
                priceError: $errors->sessionError($sessionIndex . '.ticket_prices.' . $priceIndex . '.price'),
                discountError: $errors->sessionError($sessionIndex . '.ticket_prices.' . $priceIndex . '.discount'),
            ),
            $items,
            array_keys($items),
        );
    }

    /**
     * @return EventMediaGroupViewModel[]
     */
    // Builds the fixed media upload groups for the selected event type. //
    private static function mediaGroups(AdminEventFormState $state): array
    {
        if ($state->input->media === []) {
            return [];
        }

        $slots = array_map(
            static fn($slot): EventMediaSlotViewModel => new EventMediaSlotViewModel(
                imageType: $slot->imageType,
                label: $slot->label,
                helpText: $slot->helpText,
                currentValue: $slot->currentValue,
                currentPreviewUrl: PublicAssetPath::resolve($slot->currentValue),
                error: $state->errors->mediaError($slot->imageType),
            ),
            $state->input->media,
        );

        return [new EventMediaGroupViewModel((string) $state->eventType->id(), $state->eventType->value, $slots)];
    }

    // Resolves the fixed detail-page editor URL for one stored event. //
    private static function detailEditUrl(EventType $eventType, ?int $id): string
    {
        if ($id === null || $eventType === EventType::Dance) {
            return '';
        }

        return self::routeBase($eventType) . '/' . $id . '/page';
    }
}
