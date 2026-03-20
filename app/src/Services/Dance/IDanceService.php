<?php

namespace App\Services\Dance;

interface IDanceService
{
    /**
     * @return array{
     *   artist: \App\Models\Artist,
     *   page: \App\Models\Page,
     *   albums: array,
     *   media: array,
     *   schedule: array
     *   stats: array
     * }
     */
    public function getArtistDetailPage(string $slug): array;
}