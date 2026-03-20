<?php

namespace App\ViewModels\Admin\Events;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\EventType;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class EventFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $eventTypeOptions
     * @param EventTypeTemplateViewModel[] $eventTypeTemplates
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
        public readonly string $formError,
        public readonly string $eventTypeError,
        public readonly string $titleError,
        public readonly string $heroImageError,
        public readonly string $promoVideoUrlError,
        public readonly string $promoVideoThumbnailError,
        public readonly array $eventTypeOptions,
        public readonly array $eventTypeTemplates,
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
            heading: 'Edit Event #' . $id,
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
            formError: $errors->form,
            eventTypeError: $errors->eventTypeId,
            titleError: $errors->title,
            heroImageError: $errors->heroImage,
            promoVideoUrlError: $errors->promoVideoUrl,
            promoVideoThumbnailError: $errors->promoVideoThumbnail,
            eventTypeOptions: self::buildEventTypeOptions($input, $options->eventTypes),
            eventTypeTemplates: self::buildTemplateViewModels($options->templates),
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
}