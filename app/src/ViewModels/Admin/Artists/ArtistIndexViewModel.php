<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Cms\CmsManagedArtist;
use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class ArtistIndexViewModel
{
    /**
     * @param ArtistListItemViewModel[] $items
     * @param AdminSelectOptionViewModel[] $typeOptions
     */
    public function __construct(
        public readonly array $items,
        public readonly array $typeOptions,
        public readonly string $selectedType,
        public readonly string $search,
        public readonly int $totalArtists,
    ) {}

    /**
     * @param CmsManagedArtist[] $managedArtists
     * @param string[] $artistTypes
     */
    // Builds the artist library viewmodel from the shared artist records and the current filters.
    public static function fromManagedArtists(array $managedArtists, array $artistTypes, string $selectedType, string $search): self
    {
        $items = array_map(
            static fn(CmsManagedArtist $managedArtist): ArtistListItemViewModel => ArtistListItemViewModel::fromManagedArtist($managedArtist),
            $managedArtists
        );

        $items = array_values(array_filter(
            $items,
            static function (ArtistListItemViewModel $item) use ($selectedType, $search): bool {
                if ($selectedType !== '' && strcasecmp($item->type, $selectedType) !== 0) {
                    return false;
                }

                if ($search !== '' && stripos($item->name, $search) === false) {
                    return false;
                }

                return true;
            }
        ));

        return new self(
            items: $items,
            typeOptions: self::buildTypeOptions($artistTypes, $selectedType),
            selectedType: $selectedType,
            search: $search,
            totalArtists: count($items),
        );
    }

    // Builds the empty artist library state used when the artist CMS query fails.
    public static function empty(string $selectedType, string $search): self
    {
        return new self(
            items: [],
            typeOptions: [new AdminSelectOptionViewModel('', 'All artist types', true)],
            selectedType: $selectedType,
            search: $search,
            totalArtists: 0,
        );
    }

    /**
     * @param string[] $artistTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the DB-backed artist type filter options for the artist library.
    private static function buildTypeOptions(array $artistTypes, string $selectedType): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'All artist types', $selectedType === ''),
        ];

        foreach ($artistTypes as $artistType) {
            $options[] = new AdminSelectOptionViewModel(
                value: $artistType,
                label: $artistType,
                selected: strcasecmp($selectedType, $artistType) === 0,
            );
        }

        return $options;
    }
}
