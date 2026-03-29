<?php

namespace App\ViewModels\Admin\Artists;

use App\Mappers\CmsMapper\CmsEventMediaSchemaMapper;
use App\Models\Cms\CmsArtistEditorState;
use App\Models\Cms\CmsArtistFormInput;
use App\Models\Cms\CmsArtistFormOptions;
use App\Models\Cms\CmsSectionFormState;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Events\EventMediaSlotViewModel;
use App\ViewModels\Admin\Pages\PageSectionBlockViewModel;

final class ArtistFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $typeOptions
     * @param EventMediaSlotViewModel[] $mediaSlots
     * @param \App\Models\Cms\CmsArtistAlbumFormInput[] $albums
     * @param \App\Models\Dance\ArtistStat[] $stats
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
        public readonly array $mediaSlots,
        public readonly array $albums,
        public readonly array $stats,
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
            mediaSlots: self::buildMediaSlots($state->input),
            albums: $state->input->albums,
            stats: $state->input->stats,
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
     * @return EventMediaSlotViewModel[]
     */
    // Builds the render-ready dance detail media slots shown inside the artist editor.
    private static function buildMediaSlots(CmsArtistFormInput $input): array
    {
        $schemaMapper = new CmsEventMediaSchemaMapper();
        $definitionsByType = [];

        foreach ($schemaMapper->mapForDanceArtistDetail() as $definition) {
            $definitionsByType[$definition->imageType] = $definition;
        }

        $slots = [];

        foreach ($input->mediaSlots as $slot) {
            $definition = $definitionsByType[$slot->imageType] ?? null;

            if ($definition === null) {
                continue;
            }

            $slots[] = new EventMediaSlotViewModel(
                imageType: $slot->imageType,
                label: $definition->label,
                helpText: $definition->helpText,
                currentValue: $slot->currentValue,
                currentPreviewUrl: $schemaMapper->resolvePreviewPath(null, $slot->imageType, $slot->currentValue),
                error: '',
            );
        }

        return $slots;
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
