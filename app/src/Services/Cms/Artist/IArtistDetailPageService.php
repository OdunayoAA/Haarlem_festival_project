<?php

namespace App\Services\Cms\Artist;

use App\Models\Artist;
use App\Models\Page;

interface IArtistDetailPageService
{
    public function findDetailPage(Artist $artist): ?Page;

    public function saveDetailPage(Artist $artist, int $createdBy, ?string $previousSlug = null): Page;

    public function deleteDetailPage(Artist $artist): void;
}
