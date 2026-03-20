<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsArtistSessionOption;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class ArtistFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $typeOptions
     * @param ArtistSessionGroupViewModel[] $sessionGroups
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $name,
        public readonly string $type,
        public readonly string $shortDescription,
        public readonly string $imageUrl,
        public readonly string $formError,
        public readonly string $nameError,
        public readonly string $typeError,
        public readonly string $imageError,
        public readonly array $typeOptions,
        public readonly array $sessionGroups,
    ) {}

    // Builds the create-artist viewmodel from the typed CMS artist form state.
    public static function forCreate(CmsArtistFormInput $input, CmsArtistFormOptions $options, CmsArtistFormErrors $errors): self
    {
        return self::build(
            id: null,
            heading: 'Create Artist',
            formAction: '/admin/artists/store',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Builds the edit-artist viewmodel from the typed CMS artist form state.
    public static function forEdit(int $id, CmsArtistFormInput $input, CmsArtistFormOptions $options, CmsArtistFormErrors $errors): self
    {
        return self::build(
            id: $id,
            heading: 'Edit Artist ' . $id,
            formAction: '/admin/artists/' . $id . '/update',
            input: $input,
            options: $options,
            errors: $errors,
        );
    }

    // Builds the shared artist form payload used by create and edit.
    private static function build(
        ?int $id,
        string $heading,
        string $formAction,
        CmsArtistFormInput $input,
        CmsArtistFormOptions $options,
        CmsArtistFormErrors $errors,
    ): self {
        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            name: $input->name,
            type: $input->type,
            shortDescription: $input->shortDescription,
            imageUrl: $input->imageUrl,
            formError: $errors->form,
            nameError: $errors->name,
            typeError: $errors->type,
            imageError: $errors->image,
            typeOptions: self::buildTypeOptions($input, $options),
            sessionGroups: self::buildSessionGroups($input, $options->sessionOptions),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed artist type choices for the shared CMS artist form.
    private static function buildTypeOptions(CmsArtistFormInput $input, CmsArtistFormOptions $options): array
    {
        $typeOptions = [new AdminSelectOptionViewModel('', 'Choose artist type', $input->type === '')];

        foreach ($options->artistTypes as $artistType) {
            $typeOptions[] = new AdminSelectOptionViewModel(
                value: $artistType,
                label: $artistType,
                selected: strcasecmp($input->type, $artistType) === 0,
            );
        }

        return $typeOptions;
    }

    /**
     * @param CmsArtistSessionOption[] $sessionOptions
     * @return ArtistSessionGroupViewModel[]
     */
    // Builds the grouped session choices used to attach artists to the shared schedule.
    private static function buildSessionGroups(CmsArtistFormInput $input, array $sessionOptions): array
    {
        $grouped = [];

        foreach ($sessionOptions as $sessionOption) {
            $grouped[$sessionOption->eventTypeName][] = new ArtistSessionOptionViewModel(
                value: (string) $sessionOption->sessionId,
                eventTitle: $sessionOption->eventTitle,
                sessionLabel: $sessionOption->sessionLabel,
                selected: in_array($sessionOption->sessionId, $input->sessionIds, true),
            );
        }

        $viewModels = [];
        foreach ($grouped as $eventTypeLabel => $optionsForType) {
            $viewModels[] = new ArtistSessionGroupViewModel(
                eventTypeLabel: $eventTypeLabel,
                options: $optionsForType,
            );
        }

        return $viewModels;
    }
}
