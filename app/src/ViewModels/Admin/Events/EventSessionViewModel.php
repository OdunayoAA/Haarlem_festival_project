<?php

namespace App\ViewModels\Admin\Events;

use App\ViewModels\Admin\AdminSelectOptionViewModel;

final class EventSessionViewModel
{
    /**
     * @param AdminSelectOptionViewModel[] $danceArtistOptions
     * @param EventTicketPriceViewModel[] $ticketPrices
     */
    public function __construct(
        public readonly string $id,
        public readonly string $locationId,
        public readonly string $hallId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $language,
        public readonly string $totalSeats,
        public readonly string $availableSeats,
        public readonly string $remarks,
        public readonly array $danceArtistOptions,
        public readonly string $locationError,
        public readonly string $hallError,
        public readonly string $sessionDateError,
        public readonly string $startTimeError,
        public readonly string $endTimeError,
        public readonly string $totalSeatsError,
        public readonly string $availableSeatsError,
        public readonly string $remarksError,
        public readonly string $danceArtistsError,
        public readonly string $ticketPricesError,
        public readonly array $ticketPrices,
    ) {}
}
