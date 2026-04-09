<?php

namespace App\Models\Public\Page;

/**
 * One History ticket card payload rendered on the landing page and reused inside the booking modal.
 */
final class HistoryTicketCard
{
    /**
     * @param string[] $perks
     */
    public function __construct(
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $priceLabel,
        public readonly float  $price,
        public readonly array  $perks,
        public readonly int    $ticketTypeId,
        public readonly string $btnText,
        public readonly string $btnColor,
        public readonly string $btnTextColor,
        public readonly string $cardBg,
        public readonly string $borderColor,
        public readonly string $image,
        public readonly string $note = '',
        public readonly string $spotLabel = '',
    ) {}
}
