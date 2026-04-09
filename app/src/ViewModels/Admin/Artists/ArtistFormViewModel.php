<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Admin\Artist\AdminArtistFormInput;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Services\Admin\Support\PublicAssetPath;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Events\EventMediaSlotViewModel;

final class ArtistFormViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $typeOptions
     * @param EventMediaSlotViewModel[] $mediaSlots
     * @param \App\Models\Admin\Artist\AdminArtistAlbumInput[] $albums
     * @param \App\Models\Admin\Artist\AdminArtistStatInput[] $stats
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $name,
        public readonly string $type,
        public readonly string $imageUrl,
        public readonly string $detailEditUrl,
        public readonly string $indexUrl,
        public readonly string $deleteAction,
        public readonly string $formError,
        public readonly string $nameError,
        public readonly string $typeError,
        public readonly string $imageError,
        public readonly array $typeOptions,
        public readonly array $mediaSlots,
        public readonly array $albums,
        public readonly array $stats,
    ) {}

    // Builds the artist form viewmodel from the new typed form state. //
    public static function fromFormState(AdminArtistFormState $state): self
    {
        $id = $state->id;
        $heading = $id === null ? 'Create Dance Artist' : 'Edit ' . $state->input->name;
        $formAction = $id === null ? '/admin/dance/artists/store' : '/admin/dance/artists/' . $id . '/update';

        return new self(
            id: $id,
            heading: $heading,
            formAction: $formAction,
            name: $state->input->name,
            type: $state->input->type,
            imageUrl: $state->input->imageUrl,
            detailEditUrl: $id !== null ? '/admin/dance/artists/' . $id . '/page' : '',
            indexUrl: '/admin/dance/artists',
            deleteAction: $id !== null ? '/admin/dance/artists/' . $id . '/delete' : '',
            formError: $state->errors->form,
            nameError: $state->errors->name,
            typeError: $state->errors->type,
            imageError: $state->errors->image,
            typeOptions: self::typeOptions($state->input, $state->artistTypes),
            mediaSlots: self::mediaSlots($state),
            albums: $state->input->albums,
            stats: $state->input->stats,
        );
    }

    /**
     * @param string[] $artistTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the dance artist type options. //
    private static function typeOptions(AdminArtistFormInput $input, array $artistTypes): array
    {
        $options = [new AdminSelectOptionViewModel('', 'Choose artist type', $input->type === '')];

        foreach ($artistTypes as $artistType) {
            $options[] = new AdminSelectOptionViewModel($artistType, $artistType, strcasecmp($input->type, $artistType) === 0);
        }

        return $options;
    }

    /**
     * @return EventMediaSlotViewModel[]
     */
    // Builds the render-ready dance artist media slots. //
    private static function mediaSlots(AdminArtistFormState $state): array
    {
        return array_map(
            static fn($slot): EventMediaSlotViewModel => new EventMediaSlotViewModel($slot->imageType, $slot->label, $slot->helpText, $slot->currentValue, PublicAssetPath::resolve($slot->currentValue), ''),
            $state->input->mediaSlots,
        );
    }
}
