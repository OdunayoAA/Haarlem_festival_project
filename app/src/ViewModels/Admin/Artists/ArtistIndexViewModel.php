<?php

namespace App\ViewModels\Admin\Artists;

use App\Models\Admin\Artist\AdminArtistSummary;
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
     * @param AdminArtistSummary[] $summaries
     * @param string[] $artistTypes
     */
    // Builds the dance artist library viewmodel. //
    public static function fromSummaries(array $summaries, array $artistTypes, string $selectedType, string $search): self
    {
        $items = array_map(static fn(AdminArtistSummary $summary): ArtistListItemViewModel => ArtistListItemViewModel::fromSummary($summary), $summaries);
        $items = array_values(array_filter($items, static fn(ArtistListItemViewModel $item): bool => ($selectedType === '' || strcasecmp($item->type, $selectedType) === 0) && ($search === '' || stripos($item->name, $search) !== false)));
        return new self($items, self::typeOptions($artistTypes, $selectedType), $selectedType, $search, count($items));
    }

    /**
     * @param string[] $artistTypes
     * @return AdminSelectOptionViewModel[]
     */
    // Builds the dance artist filter options. //
    private static function typeOptions(array $artistTypes, string $selectedType): array
    {
        $options = [new AdminSelectOptionViewModel('', 'All artist types', $selectedType === '')];

        foreach ($artistTypes as $artistType) {
            $options[] = new AdminSelectOptionViewModel($artistType, $artistType, strcasecmp($selectedType, $artistType) === 0);
        }

        return $options;
    }
}
