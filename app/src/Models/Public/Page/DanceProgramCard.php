<?php

namespace App\Models\Public\Page;

final class DanceProgramCard
{
    /**
     * @param DanceProgramArtist[] $artists
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $card_image,
        public readonly string $hero_image,
        public readonly string $session_date,
        public readonly string $start_time,
        public readonly string $end_time,
        public readonly string $location_name,
        public readonly string $day,
        public readonly array $artists,
        public readonly bool $is_multi_artist,
        public readonly string $artists_popup_json,
    ) {}
}
