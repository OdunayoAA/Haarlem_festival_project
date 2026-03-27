<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsArtistSessionOption;
use App\Models\Cms\CmsSectionFormState;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Pages\PageSectionBlockViewModel;

final class ArtistFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $typeOptions
     * @param ArtistSessionGroupViewModel[] $sessionGroups
     * @param PageSectionBlockViewModel[] $detailPageBlocks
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
        public readonly array $detailPageBlocks,
    ) {}

    // Builds the create-artist viewmodel from the typed CMS artist form state.
    public static function forCreate(CmsArtistFormInput $input, CmsArtistFormOptions $options, CmsArtistFormErrors $errors, array $detailBlocks = []): self
    {
        return self::build(
            id: null,
            heading: 'Create Dance Artist',
            formAction: '/admin/artists/store',
            input: $input,
            options: $options,
            errors: $errors,
            detailBlocks: $detailBlocks,
        );
    }

    // Builds the edit-artist viewmodel from the typed CMS artist form state.
    public static function forEdit(int $id, CmsArtistFormInput $input, CmsArtistFormOptions $options, CmsArtistFormErrors $errors, array $detailBlocks = []): self
    {
        $heading = trim($input->name) !== '' ? 'Edit ' . $input->name : 'Edit Dance Artist ' . $id;

        return self::build(
            id: $id,
            heading: $heading,
            formAction: '/admin/artists/' . $id . '/update',
            input: $input,
            options: $options,
            errors: $errors,
            detailBlocks: $detailBlocks,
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
        array $detailBlocks,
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
            detailPageBlocks: self::buildDetailPageBlocks($detailBlocks),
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

    /**
     * @param CmsSectionFormState[] $detailBlocks
     * @return PageSectionBlockViewModel[]
     */
    // Builds the render-ready Dance artist detail-page blocks shown inside the artist editor.
    private static function buildDetailPageBlocks(array $detailBlocks): array
    {
        return PageSectionBlockViewModel::fromBlockStates($detailBlocks);
    }
}
