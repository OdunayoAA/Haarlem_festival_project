<?php

namespace App\ViewModels\Dance;

use App\Models\Public\Dance\DanceArtistDetailPageData;

final class DanceArtistDetailPageViewModel
{
    public function __construct(
        public readonly DanceArtistDetailPageData $data,
        public readonly array $sections,
        public readonly string $title,
        public readonly string $css = '/css/dance/artist-detail.css',
        public readonly string $mainClass = 'dance-detail',
        public readonly string $viewFolder = 'dance',
    ) {}

    // Wraps the typed Dance artist page data in the render-ready viewmodel. //
    public static function fromData(DanceArtistDetailPageData $data): self
    {
        $title = trim((string) ($data->artist->name ?? ''));

        return new self(
            data: $data,
            sections: $data->page->sections,
            title: $title !== '' ? $title . ' - Dance - Haarlem Festival' : 'Dance - Haarlem Festival',
        );
    }
}
