<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Cms\CmsArtistEditorState;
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

    // Builds the artist form viewmodel from one typed CMS editor state.
    public static function fromEditorState(CmsArtistEditorState $state): self
    {
        $id = $state->id;
        $heading = $id === null
            ? 'Create Dance Artist'
            : (trim($state->input->name) !== '' ? 'Edit ' . $state->input->name : 'Edit Dance Artist ' . $id);
        $formAction = $id === null ? '/admin/artists/store' : '/admin/artists/' . $id . '/update';

        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            name: $state->input->name,
            type: $state->input->type,
            shortDescription: $state->input->shortDescription,
            imageUrl: $state->input->imageUrl,
            formError: $state->errors->form,
            nameError: $state->errors->name,
            typeError: $state->errors->type,
            imageError: $state->errors->image,
            typeOptions: self::buildTypeOptions($state->input, $state->options),
            sessionGroups: self::buildSessionGroups($state->input, $state->options->sessionOptions),
            detailPageBlocks: self::buildDetailPageBlocks($state->detailBlocks),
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