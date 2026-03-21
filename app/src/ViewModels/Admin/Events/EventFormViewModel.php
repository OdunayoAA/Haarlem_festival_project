<?php

namespace App\ViewModels\Admin\Events;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\EventType;
use App\Models\Hall;
use App\Models\Location;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class EventFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param EventTypeTemplateViewModel[] $eventTypeTemplates
     * @param AdminSelectOptionViewModel[] $locationOptions
     * @param AdminSelectOptionViewModel[] $hallOptions
     * @param EventSessionViewModel[] $sessions
     * @param EventPassViewModel[] $passes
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
        public readonly bool $showEventTypeSelector,
        public readonly bool $showPassManager,
        public readonly string $sharedPassNotice,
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
        public readonly array $passes,
    ) {}

    // Builds the create-event viewmodel from the typed CMS event form state.
    public static function forCreate(CmsEventFormInput $input, CmsEventFormOptions $options, CmsEventFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Event',
            formAction: '/admin/events/store',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Builds the edit-event viewmodel from the typed CMS event form state.
    public static function forEdit(int $id, CmsEventFormInput $input, CmsEventFormOptions $options, CmsEventFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Event ' . $id,
            formAction: '/admin/events/' . $id . '/update',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Builds the shared event form payload used by create and edit.
    private static function build(
        ?int $id,
        string $heading,
        string $formAction,
        CmsEventFormInput $input,
        CmsEventFormOptions $options,
        CmsEventFormErrors $errors,
    ): self {
        $showPassManager = $id !== null;

        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            eventTypeId: $input->eventTypeId !== null ? (string) $input->eventTypeId : '',
            title: $input->title,
            description: $input->description,
            heroImage: $input->heroImage,
            promoVideoUrl: $input->promoVideoUrl,
            promoVideoThumbnail: $input->promoVideoThumbnail,
            derivedSlug: $input->derivedSlug(),
            eventTypeLabel: self::resolveEventTypeLabel($input, $options->eventTypes),
            showEventTypeSelector: $id === null,
            showPassManager: $showPassManager,
            sharedPassNotice: $showPassManager
                ? 'Festival passes are shared across every event that belongs to this event type.'
                : 'Festival passes become editable after the event is created because they are shared by event type.',
            formError: $errors->form,
            eventTypeError: $errors->eventTypeId,
            titleError: $errors->title,
            descriptionError: $errors->description,
            heroImageError: $errors->heroImage,
            promoVideoUrlError: $errors->promoVideoUrl,
            promoVideoThumbnailError: $errors->promoVideoThumbnail,
            eventTypeOptions: self::buildEventTypeOptions($input, $options->eventTypes),
            eventTypeTemplates: self::buildTemplateViewModels($options->templates),
            locationOptions: self::buildLocationOptions($options->locations),
            hallOptions: self::buildHallOptions($options->halls, $options->locations),
            sessions: self::buildSessionViewModels($input, $options, $errors),
            passes: self::buildPassViewModels($input, $showPassManager, $errors),
        );
    }

    /**
     * @param EventType[] $eventTypes
     */
    // Resolves the selected event type label for the shared CMS event form.
    private static function resolveEventTypeLabel(CmsEventFormInput $input, array $eventTypes): string
    {
        if ($input->eventTypeId === null) {
            return '';
        }

        foreach ($eventTypes as $eventType) {
            if ($eventType->id === $input->eventTypeId) {
                return $eventType->name;
            }
        }

        return '';
    }

    /**
     * @param EventType[] $eventTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed event type dropdown for the shared CMS event form.
    private static function buildEventTypeOptions(CmsEventFormInput $input, array $eventTypes): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'Choose event type', $input->eventTypeId === null),
        ];

        foreach ($eventTypes as $eventType) {
            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($eventType->id ?? 0),
                label: $eventType->name,
                selected: $input->eventTypeId === $eventType->id,
            );
        }

        return $options;
    }

    /**
     * @param CmsEventTypeTemplate[] $templates
     * @return EventTypeTemplateViewModel[]
     */
    // Builds the event-type template hints shown below the dropdown.
    private static function buildTemplateViewModels(array $templates): array
    {
        return array_map(
            static fn(CmsEventTypeTemplate $template): EventTypeTemplateViewModel => new EventTypeTemplateViewModel(
                eventTypeId: (string) ($template->eventType->id ?? 0),
                eventTypeLabel: $template->eventType->name,
                defaultSectionLabels: array_map(
                    static fn(string $sectionType): string => ucwords(str_replace('_', ' ', $sectionType)),
                    $template->defaultSectionTypes,
                ),
            ),
            $templates
        );
    }

    /**
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the location options used by the generic CMS session editor.
    private static function buildLocationOptions(array $locations): array
    {
        $options = [new AdminSelectOptionViewModel('', 'Choose location')];

        foreach ($locations as $location) {
            $label = $location->name;
            $address = trim($location->fullAddress());

            if ($address !== '') {
                $label .= ' - ' . $address;
            }

            $options[] = new AdminSelectOptionViewModel(
                value: (string) $location->id,
                label: $label,
            );
        }

        return $options;
    }

    /**
     * @param Hall[] $halls
     * @param Location[] $locations
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the hall options used by the generic CMS session editor.
    private static function buildHallOptions(array $halls, array $locations): array
    {
        $locationsById = [];

        foreach ($locations as $location) {
            $locationsById[$location->id] = $location;
        }

        $options = [new AdminSelectOptionViewModel('', 'Choose hall (optional)')];

        foreach ($halls as $hall) {
            $locationName = $locationsById[$hall->location_id]->name ?? 'Location';
            $capacityLabel = $hall->capacity > 0 ? ' (capacity ' . $hall->capacity . ')' : '';

            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($hall->id ?? 0),
                label: $locationName . ' - ' . $hall->name . $capacityLabel,
            );
        }

        return $options;
    }

    /**
     * @return EventSessionViewModel[]
     */
    // Builds the nested CMS session rows used by the shared event form.
    private static function buildSessionViewModels(CmsEventFormInput $input, CmsEventFormOptions $options, CmsEventFormErrors $errors): array
    {
        $sourceSessions = $input->sessions;

        if ($sourceSessions === []) {
            $sourceSessions[] = CmsEventSessionFormInput::empty($options->ticketTypes);
        }

        $sessions = [];

        foreach ($sourceSessions as $sessionIndex => $session) {
            $sessions[] = new EventSessionViewModel(
                id: $session->id !== null ? (string) $session->id : '',
                locationId: $session->locationId,
                hallId: $session->hallId,
                sessionDate: $session->sessionDate,
                startTime: $session->startTime,
                endTime: $session->endTime,
                language: $session->language,
                totalSeats: $session->totalSeats,
                availableSeats: $session->availableSeats,
                remarks: $session->remarks,
                locationError: $errors->sessionError($sessionIndex . '.location_id'),
                hallError: $errors->sessionError($sessionIndex . '.hall_id'),
                sessionDateError: $errors->sessionError($sessionIndex . '.session_date'),
                startTimeError: $errors->sessionError($sessionIndex . '.start_time'),
                endTimeError: $errors->sessionError($sessionIndex . '.end_time'),
                totalSeatsError: $errors->sessionError($sessionIndex . '.total_seats'),
                availableSeatsError: $errors->sessionError($sessionIndex . '.available_seats'),
                remarksError: $errors->sessionError($sessionIndex . '.remarks'),
                ticketPricesError: $errors->sessionError($sessionIndex . '.ticket_prices'),
                ticketPrices: self::buildTicketPriceViewModels($sessionIndex, $session->ticketPrices, $errors),
            );
        }

        return $sessions;
    }

    /**
     * @param CmsEventTicketPriceFormInput[] $ticketPrices
     * @return EventTicketPriceViewModel[]
     */
    // Builds the nested ticket-price rows used inside one CMS session card.
    private static function buildTicketPriceViewModels(int $sessionIndex, array $ticketPrices, CmsEventFormErrors $errors): array
    {
        $items = [];

        foreach ($ticketPrices as $priceIndex => $ticketPrice) {
            $basePath = $sessionIndex . '.ticket_prices.' . $priceIndex;

            $items[] = new EventTicketPriceViewModel(
                ticketTypeId: $ticketPrice->ticketTypeId !== null ? (string) $ticketPrice->ticketTypeId : '',
                ticketTypeLabel: $ticketPrice->ticketTypeName,
                price: $ticketPrice->price,
                discount: $ticketPrice->discount,
                priceError: $errors->sessionError($basePath . '.price'),
                discountError: $errors->sessionError($basePath . '.discount'),
            );
        }

        return $items;
    }

    /**
     * @return EventPassViewModel[]
     */
    // Builds the nested shared festival-pass rows used by the event-type pass editor.
    private static function buildPassViewModels(CmsEventFormInput $input, bool $showPassManager, CmsEventFormErrors $errors): array
    {
        if (!$showPassManager) {
            return [];
        }

        $sourcePasses = $input->passes;

        if ($sourcePasses === []) {
            $sourcePasses[] = CmsEventPassFormInput::empty();
        }

        $passes = [];

        foreach ($sourcePasses as $passIndex => $festivalPass) {
            $passes[] = new EventPassViewModel(
                id: $festivalPass->id !== null ? (string) $festivalPass->id : '',
                title: $festivalPass->title,
                subtitle: $festivalPass->subtitle,
                description: $festivalPass->description,
                price: $festivalPass->price,
                badgeText: $festivalPass->badgeText,
                disclaimer: $festivalPass->disclaimer,
                imageUrl: $festivalPass->imageUrl,
                buttonText: $festivalPass->buttonText,
                buttonUrl: $festivalPass->buttonUrl,
                sortOrder: $festivalPass->sortOrder,
                isVisible: $festivalPass->isVisible,
                titleError: $errors->passError($passIndex . '.title'),
                priceError: $errors->passError($passIndex . '.price'),
                buttonUrlError: $errors->passError($passIndex . '.button_url'),
                sortOrderError: $errors->passError($passIndex . '.sort_order'),
            );
        }

        return $passes;
    }
}
