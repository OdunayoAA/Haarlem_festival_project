<?php

namespace App\ViewModels\Admin\Dance;

use App\Models\Admin\Artist\AdminArtistSummary;
use App\ViewModels\Admin\Artists\ArtistListItemViewModel;

final class DanceArtistIndexViewModel
{
    /**
     * @param ArtistListItemViewModel[] $items
     */
    public function __construct(
        public readonly array $items,
        public readonly int $totalArtists,
        public readonly string $title = 'Dance Artists - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-text-editor.css',
    ) {}

    // Builds the Dance artist index viewmodel from the summary collection. //
    public static function fromArtists(array $artists): self
    {
        $items = array_map(static fn(AdminArtistSummary $summary): ArtistListItemViewModel => ArtistListItemViewModel::fromSummary($summary), $artists);
        return new self($items, count($items));
    }
}
