<?php

namespace App\ViewModels\Admin\Pages;

use App\Enum\CmsPageType;
use App\Models\Cms\CmsPageDefinition;
use App\Models\Cms\CmsPageFormErrors;
use App\Models\Cms\CmsPageFormInput;
use App\Models\Cms\CmsPageFormOptions;
use App\Models\Event;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class PageFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $pageTypeOptions
     * @param AdminSelectOptionViewModel[] $pageOptions
     * @param AdminSelectOptionViewModel[] $eventOptions
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $pageType,
        public readonly string $pageDefinitionId,
        public readonly string $eventId,
        public readonly string $derivedTitle,
        public readonly string $derivedSlug,
        public readonly string $formError,
        public readonly string $pageTypeError,
        public readonly string $pageError,
        public readonly string $eventError,
        public readonly array $pageTypeOptions,
        public readonly array $pageOptions,
        public readonly array $eventOptions,
    ) {}

    // Builds the create-page viewmodel from the typed CMS form state.
    public static function forCreate(CmsPageFormInput $input, CmsPageFormOptions $options, CmsPageFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Page',
            formAction: '/admin/pages/store',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Builds the edit-page viewmodel from the typed CMS form state.
    public static function forEdit(int $id, CmsPageFormInput $input, CmsPageFormOptions $options, CmsPageFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Page #' . $id,
            formAction: '/admin/pages/' . $id . '/update',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Tells the view whether the fixed-page controls should be shown.
    public function isFixedPage(): bool
    {
        return $this->pageType === CmsPageType::Fixed->value;
    }

    // Tells the view whether the landing-page controls should be shown.
    public function isLandingPage(): bool
    {
        return $this->pageType === CmsPageType::Landing->value;
    }

    // Tells the view whether the event-detail controls should be shown.
    public function isEventDetailPage(): bool
    {
        return $this->pageType === CmsPageType::EventDetail->value;
    }

    // Builds the shared page form viewmodel payload used by create and edit.
    private static function build(
        ?int $id,
        string $heading,
        string $formAction,
        CmsPageFormInput $input,
        CmsPageFormOptions $options,
        CmsPageFormErrors $errors,
    ): self {
        $selectedDefinition = self::findSelectedDefinition($input, $options->pageDefinitions);
        $selectedEvent = self::findSelectedEvent($input, $options->events);

        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            pageType: $input->pageType->value,
            pageDefinitionId: $input->pageDefinitionId !== null ? (string) $input->pageDefinitionId : '',
            eventId: $input->eventId !== null ? (string) $input->eventId : '',
            derivedTitle: self::deriveTitle($selectedDefinition, $selectedEvent),
            derivedSlug: self::deriveSlug($selectedDefinition, $selectedEvent),
            formError: $errors->form,
            pageTypeError: $errors->pageType,
            pageError: $errors->pageDefinitionId,
            eventError: $errors->eventId,
            pageTypeOptions: self::buildPageTypeOptions($input),
            pageOptions: self::buildPageOptions($input, $options->pageDefinitions),
            eventOptions: self::buildEventOptions($input, $options->events),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the dropdown that lets admin choose the page type first.
    private static function buildPageTypeOptions(CmsPageFormInput $input): array
    {
        $options = [];

        foreach ([CmsPageType::Fixed, CmsPageType::Landing] as $pageType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $pageType->value,
                label: $pageType->label(),
                selected: $input->pageType === $pageType,
            );
        }

        return $options;
    }

    /**
     * @param CmsPageDefinition[] $definitions
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed page-definition dropdown for fixed and landing pages.
    private static function buildPageOptions(CmsPageFormInput $input, array $definitions): array
    {
        $placeholder = $input->pageType === CmsPageType::Landing ? 'Choose landing page' : 'Choose fixed page';
        $options = [
            new AdminSelectOptionViewModel('', $placeholder, $input->pageDefinitionId === null),
        ];

        foreach ($definitions as $definition) {
            if ($definition->pageType !== $input->pageType->value) {
                continue;
            }

            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($definition->id ?? 0),
                label: $definition->title . ' (' . $definition->slug . ')',
                selected: $input->pageDefinitionId === $definition->id,
            );
        }

        return $options;
    }

    /**
     * @param Event[] $events
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the linked-event dropdown from the shared events table.
    private static function buildEventOptions(CmsPageFormInput $input, array $events): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'Choose linked event', $input->eventId === null),
        ];

        foreach ($events as $event) {
            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($event->id ?? 0),
                label: $event->title . ' (#' . (int) ($event->id ?? 0) . ')',
                selected: $input->eventId === $event->id,
            );
        }

        return $options;
    }

    /**
     * @param CmsPageDefinition[] $definitions
     */
    // Finds the currently selected page definition for fixed and landing pages.
    private static function findSelectedDefinition(CmsPageFormInput $input, array $definitions): ?CmsPageDefinition
    {
        foreach ($definitions as $definition) {
            if ($definition->id === $input->pageDefinitionId) {
                return $definition;
            }
        }

        return null;
    }

    /**
     * @param Event[] $events
     */
    // Finds the currently selected linked event for event detail pages.
    private static function findSelectedEvent(CmsPageFormInput $input, array $events): ?Event
    {
        foreach ($events as $event) {
            if ($event->id === $input->eventId) {
                return $event;
            }
        }

        return null;
    }

    // Derives the title preview shown in the admin page form.
    private static function deriveTitle(?CmsPageDefinition $definition, ?Event $event): string
    {
        if ($event !== null) {
            return $event->title;
        }

        return $definition?->title ?? '';
    }

    // Derives the slug preview shown in the admin page form.
    private static function deriveSlug(?CmsPageDefinition $definition, ?Event $event): string
    {
        if ($event !== null) {
            return $event->slug;
        }

        return $definition?->slug ?? '';
    }
}

