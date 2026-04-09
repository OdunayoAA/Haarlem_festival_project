<?php

namespace App\Models\Public\Page;

use App\Models\Database\Content\Image;

final class JazzArtistOverviewCard
{
    /**
     * @param JazzCardSession[] $sessions
     * @param JazzSessionRow[] $sessionRows
     * @param array<int, mixed> $artists
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly string $descriptionPlain,
        public readonly ?Image $cardImage,
        public readonly string $cardImageUrl,
        public readonly array $sessions,
        public readonly array $sessionRows,
        public readonly string $sessionDaysAttr,
        public readonly array $artists,
        public readonly ?float $minPrice,
        public readonly string $priceLabel,
        public readonly string $detailUrl,
        public readonly string $programUrl,
    ) {}
}
