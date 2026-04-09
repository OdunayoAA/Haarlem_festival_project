<?php

namespace App\ViewModels\Admin\Story;

use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class StoryEventSessionViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $locationOptions
     * @param StoryEventTicketPriceViewModel[] $ticketPrices
     */
    public function __construct(
        public readonly string $id,
        public readonly string $locationId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $language,
        public readonly string $totalSeats,
        public readonly string $availableSeats,
        public readonly string $remarks,
        public readonly string $locationError,
        public readonly string $sessionDateError,
        public readonly string $startTimeError,
        public readonly string $endTimeError,
        public readonly string $totalSeatsError,
        public readonly string $availableSeatsError,
        public readonly string $ticketPricesError,
        public readonly array $locationOptions,
        public readonly array $ticketPrices,
    ) {}
}
