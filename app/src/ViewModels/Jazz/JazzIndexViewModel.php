<?php
namespace App\ViewModels\Jazz;

use App\Models\Jazz\JazzLandingContent;
use App\Models\Jazz\JazzEventCard;

final class JazzIndexViewModel
{
    /** @param JazzEventCard[] $cards */
    public function __construct(
        public JazzLandingContent $content,
        public array $cards
    ) {}
}