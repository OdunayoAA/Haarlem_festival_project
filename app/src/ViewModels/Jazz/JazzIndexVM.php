<?php
namespace App\Models\ViewModels\Jazz;

use App\Models\Database\Content\PageSection;

final class JazzIndexVM
{
    /**
     * @param JazzEventCardVM[] $cards
     * @param string[] $days  (YYYY-MM-DD)
     */
    public function __construct(
        public ?PageSection $heroSection,
        public ?PageSection $aboutSection,
        public array $cards,
        public array $days
    ) {}
}
