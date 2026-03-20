<?php

namespace App\Models\Cms;

final class CmsArtistSessionOption
{
    public function __construct(
        public readonly int $sessionId,
        public readonly string $eventTypeName,
        public readonly string $eventTitle,
        public readonly string $sessionLabel,
    ) {}
}