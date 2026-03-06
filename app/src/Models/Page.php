<?php

namespace App\Models;

class Page {
    public function __construct(
        public readonly int     $id,
        public readonly ?int    $eventId,
        public readonly ?int    $eventTypeId,
        public readonly string  $title,
        public readonly string  $slug,
        public readonly string  $eventType,
        public array            $sections = []
    ) {}
}