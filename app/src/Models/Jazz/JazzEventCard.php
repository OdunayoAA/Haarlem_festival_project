<?php
namespace App\Models\Jazz;

final class JazzEventCard
{
    public function __construct(
        public int $id,
        public string $title,
        public string $slug,
        public ?string $subtitle,
        public ?string $cardImage,
        public ?string $cardDescription,
        public ?float $priceFrom,
        public ?int $durationMinutes
    ) {}
}