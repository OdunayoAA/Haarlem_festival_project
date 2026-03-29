<?php

namespace App\Models\Page;

final class HistoryTicketCard
{
    public function __construct(
        public readonly string $title,
        public readonly string $priceLabel,
        public readonly string $note,
        public readonly string $spotLabel,
    ) {}
}
