<?php

namespace App\Models\Database\Event;

final class SessionArtist
{
    public function __construct(
        public int $session_id = 0,
        public int $artist_id = 0,
    ) {}
}
