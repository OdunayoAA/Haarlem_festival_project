<?php

namespace App\ViewModels\Admin\Events;

use App\Enum\EventType as EventTypeEnum;
use App\Mappers\CmsMapper\CmsEventMediaSchemaMapper;
use App\Models\Cms\CmsEventEditorState;
use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\EventType;
use App\Models\Hall;
use App\Models\Location;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Pages\PageSectionBlockViewModel;

final class EventFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param EventTypeTemplateViewModel[] $eventTypeTemplates
     * @param AdminSelectOptionViewModel[] $locationOptions
     * @param AdminSelectOptionViewModel[] $hallOptions
     * @param EventSessionViewModel[] $sessions
     * @param EventPassViewModel[] $passes
     * @param EventMediaGroupViewModel[] $mediaGroups
     * @param PageSectionBlockViewModel[] $detailPageBlocks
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
        public readonly bool $showPassManager,
        public readonly bool $showDanceArtistPicker,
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
        public readonly EventSessionViewModel $emptySession,
        public readonly array $passes,
        public readonly EventPassViewModel $emptyPass,
        public readonly array $mediaGroups,
        public readonly array $detailPageBlocks,
    ) {}

    // Builds the event form viewmodel from one typed CMS editor state.
    public static function fromEditorState(CmsEventEditorState $state): self
    {
        $id = $state->id;
        $heading = $id === null
            ? 'Create Event'
            : (trim($state->input->title) !== '' ? 'Edit ' . $state->input->title : 'Edit Event ' . $id);
        $formAction = $id === null ? '/admin/events/store' : '/admin/events/' . $id . '/update';

        return self::build(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            input: $state->input,
            options: $state->options,
            errors: $state->errors,
            detailBlocks: $state->detailBlocks,
        );
    }

    // Builds the shared event form payload used by create and edit.
    private static function build(
        ?int $id,
        string $heading,
        string $formAction,
        CmsEventFormInput $input,
        $options,
        CmsEventFormErrors $errors,
        array $detailBlocks,
    ): self {
        $showPassManager = $id !== null;
        $selectedEventType = self::selectedEventType($input->eventTypeId);
        $showDanceArtistPicker = $selectedEventType === EventTypeEnum::Dance;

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
            descriptionHelp: self::descriptionHelp($selectedEventType),
            cardImageLabel: self::cardImageLabel($selectedEventType),
            cardImageHelp: self::cardImageHelp($selectedEventType),
            showPromoVideoFields: self::showPromoVideoFields($selectedEventType),
            promoVideoHelp: 'This video appears in the Jazz detail hero.',
            promoVideoThumbnailHelp: 'This thumbnail appears before the Jazz promo video starts playing.',
            showEventTypeSelector: $id === null,
            showPassManager: $showPassManager,
            showDanceArtistPicker: $showDanceArtistPicker,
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
            sessions: self::buildSessionViewModels($input, $options, $errors, $showDanceArtistPicker),
            emptySession: self::buildEmptySessionViewModel($options, $showDanceArtistPicker),
            passes: self::buildPassViewModels($input, $showPassManager, $errors),
            emptyPass: self::buildEmptyPassViewModel(),
            mediaGroups: self::buildMediaGroups($input, $options->templates, $errors),
            detailPageBlocks: self::buildDetailPageBlocks($detailBlocks),
        );
    }

    // Resolves the selected enum-backed event type used by the CMS form.
    private static function selectedEventType(?int $eventTypeId): ?EventTypeEnum
    {
        return $eventTypeId !== null ? EventTypeEnum::fromId($eventTypeId) : null;
    }

    // Resolves the description guidance shown for the selected event type.
    private static function descriptionHelp(?EventTypeEnum $eventType): string
    {
        return match ($eventType) {
            EventTypeEnum::Jazz => 'This description appears in the Jazz detail hero and the Jazz landing cards.',
            EventTypeEnum::Stories => 'This description appears on Story landing cards and in the Story schedule.',
            EventTypeEnum::Yummy => 'This description supports the restaurant card summary and the public event overview.',
            EventTypeEnum::History => 'This description feeds the History landing cards and overview copy.',
            EventTypeEnum::Dance => 'This description supports the dance program card. Dance artist detail content stays in the Dance artist CMS.',
            default => 'This description supports the public event cards and detail page summary.',
        };
    }

    // Resolves the main event image label shown for the selected event type.
    private static function cardImageLabel(?EventTypeEnum $eventType): string
    {
        return match ($eventType) {
            EventTypeEnum::Stories => 'Story Card Image',
            EventTypeEnum::Yummy => 'Restaurant Card Image',
            EventTypeEnum::History => 'History Card Image',
            default => 'Card Image',
        };
    }

    // Resolves the main event image help text shown for the selected event type.
    private static function cardImageHelp(?EventTypeEnum $eventType): string
    {
        return match ($eventType) {
            EventTypeEnum::Jazz => 'This image feeds the Jazz landing cards and acts as the fallback when no Jazz detail hero image is uploaded.',
            EventTypeEnum::Stories => 'This image feeds the Story landing cards and the Story schedule cards.',
            EventTypeEnum::Yummy => 'This image feeds the Yummy restaurant cards on the public landing page.',
            EventTypeEnum::History => 'This image feeds the History landing cards and the map location previews.',
            default => 'This image feeds the public landing and card views for this event.',
        };
    }

    // Tells the form whether the selected event type uses the Jazz promo video fields.
    private static function showPromoVideoFields(?EventTypeEnum $eventType): bool
    {
        return $eventType === EventTypeEnum::Jazz;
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
                mediaSlotLabels: array_map(
                    static fn($mediaSlot): string => $mediaSlot->label,
                    $template->mediaSlots,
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
    private static function buildSessionViewModels(CmsEventFormInput $input, $options, CmsEventFormErrors $errors, bool $showDanceArtistPicker): array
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
                danceArtistOptions: $showDanceArtistPicker ? self::buildDanceArtistOptions($options->danceArtists, $session->artistIds) : [],
                locationError: $errors->sessionError($sessionIndex . '.location_id'),
                hallError: $errors->sessionError($sessionIndex . '.hall_id'),
                sessionDateError: $errors->sessionError($sessionIndex . '.session_date'),
                startTimeError: $errors->sessionError($sessionIndex . '.start_time'),
                endTimeError: $errors->sessionError($sessionIndex . '.end_time'),
                totalSeatsError: $errors->sessionError($sessionIndex . '.total_seats'),
                availableSeatsError: $errors->sessionError($sessionIndex . '.available_seats'),
                remarksError: $errors->sessionError($sessionIndex . '.remarks'),
                danceArtistsError: $errors->sessionError($sessionIndex . '.artist_ids'),
                ticketPricesError: $errors->sessionError($sessionIndex . '.ticket_prices'),
                ticketPrices: self::buildTicketPriceViewModels($sessionIndex, $session->ticketPrices, $errors),
            );
        }

        return $sessions;
    }

    // Builds the empty session card template used by the event CMS add-session action.
    private static function buildEmptySessionViewModel($options, bool $showDanceArtistPicker): EventSessionViewModel
    {
        $session = CmsEventSessionFormInput::empty($options->ticketTypes);

        return new EventSessionViewModel(
            id: '',
            locationId: '',
            hallId: '',
            sessionDate: '',
            startTime: '',
            endTime: '',
            language: '',
            totalSeats: '',
            availableSeats: '',
            remarks: '',
            danceArtistOptions: $showDanceArtistPicker ? self::buildDanceArtistOptions($options->danceArtists, []) : [],
            locationError: '',
            hallError: '',
            sessionDateError: '',
            startTimeError: '',
            endTimeError: '',
            totalSeatsError: '',
            availableSeatsError: '',
            remarksError: '',
            danceArtistsError: '',
            ticketPricesError: '',
            ticketPrices: self::buildTicketPriceViewModels(-1, $session->ticketPrices, CmsEventFormErrors::empty()),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the selectable dance-artist list shown inside each dance session row.
    private static function buildDanceArtistOptions(array $danceArtists, array $selectedArtistIds): array
    {
        $options = [];

        foreach ($danceArtists as $danceArtist) {
            $artistId = (int) ($danceArtist->id ?? 0);
            if ($artistId <= 0) {
                continue;
            }

            $options[] = new AdminSelectOptionViewModel(
                value: (string) $artistId,
                label: trim((string) ($danceArtist->name ?? 'Dance artist')),
                selected: in_array($artistId, $selectedArtistIds, true),
            );
        }

        return $options;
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
        $eventTypeId = $input->eventTypeId;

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
                imagePreviewUrl: self::resolvePassPreviewPath($eventTypeId, $festivalPass->imageUrl),
                buttonText: $festivalPass->buttonText,
                buttonUrl: $festivalPass->buttonUrl,
                sortOrder: $festivalPass->sortOrder,
                titleError: $errors->passError($passIndex . '.title'),
                priceError: $errors->passError($passIndex . '.price'),
                imageError: $errors->passError($passIndex . '.image_upload'),
                buttonUrlError: $errors->passError($passIndex . '.button_url'),
                sortOrderError: $errors->passError($passIndex . '.sort_order'),
            );
        }

        return $passes;
    }

    // Builds the empty shared pass card template used by the event CMS add-pass action.
    private static function buildEmptyPassViewModel(): EventPassViewModel
    {
        return new EventPassViewModel(
            id: '',
            title: '',
            subtitle: '',
            description: '',
            price: '',
            badgeText: '',
            disclaimer: '',
            imageUrl: '',
            imagePreviewUrl: '',
            buttonText: '',
            buttonUrl: '',
            sortOrder: '0',
            titleError: '',
            priceError: '',
            imageError: '',
            buttonUrlError: '',
            sortOrderError: '',
        );
    }

    // Resolves the current public preview path used by one shared festival-pass image.
    private static function resolvePassPreviewPath(?int $eventTypeId, string $storedValue): string
    {
        $value = trim($storedValue);

        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, '/') || str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '//')) {
            return $value;
        }

        return match ($eventTypeId) {
            1 => '/assets/jazz/passes/' . ltrim($value, '/'),
            3 => '/assets/dance/passes/' . ltrim($value, '/'),
            default => '/uploads/' . ltrim($value, '/'),
        };
    }

    /**
     * @param CmsEventTypeTemplate[] $templates
     * @return EventMediaGroupViewModel[]
     */
    // Builds the template-aware event media groups shown by the shared event CMS form.
    private static function buildMediaGroups(CmsEventFormInput $input, array $templates, CmsEventFormErrors $errors): array
    {
        $groups = [];
        $schemaMapper = new CmsEventMediaSchemaMapper();
        $slotsByType = [];

        foreach ($input->mediaSlots as $mediaSlot) {
            $slotsByType[$mediaSlot->imageType] = $mediaSlot;
        }

        foreach ($templates as $template) {
            if ($template->mediaSlots === []) {
                continue;
            }

            $slotViewModels = [];

            foreach ($template->mediaSlots as $mediaSlotDefinition) {
                $mediaSlot = $slotsByType[$mediaSlotDefinition->imageType] ?? null;
                $currentValue = $mediaSlot?->currentValue ?? '';

                $slotViewModels[] = new EventMediaSlotViewModel(
                    imageType: $mediaSlotDefinition->imageType,
                    label: $mediaSlotDefinition->label,
                    helpText: $mediaSlotDefinition->helpText,
                    currentValue: $currentValue,
                    currentPreviewUrl: $schemaMapper->resolvePreviewPath($template->eventType->id, $mediaSlotDefinition->imageType, $currentValue),
                    error: $errors->mediaSlotError($mediaSlotDefinition->imageType),
                );
            }

            $groups[] = new EventMediaGroupViewModel(
                eventTypeId: (string) ($template->eventType->id ?? 0),
                eventTypeLabel: $template->eventType->name,
                slots: $slotViewModels,
            );
        }

        return $groups;
    }

    /**
     * @param CmsSectionFormState[] $detailBlocks
     * @return PageSectionBlockViewModel[]
     */
    // Builds the render-ready detail-page content blocks shown inside the event editor.
    private static function buildDetailPageBlocks(array $detailBlocks): array
    {
        return PageSectionBlockViewModel::fromBlockStates($detailBlocks);
    }
}
