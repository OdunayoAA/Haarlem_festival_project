<?php
namespace App\Models;

class Event
{
    public function __construct(
        public int $id,
        public int $eventTypeId,
        public string $title,
        public string $slug,
        public ?string $description,
        public ?string $heroImage
    ) {}
}