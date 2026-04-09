<?php

namespace App\Models\Admin\Story;

final class StoryEventSessionInput
{
    /**
     * @param StoryEventTicketPriceInput[] $ticketPrices
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $locationId,
        public readonly string $sessionDate,
        public readonly string $startTime,
        public readonly string $endTime,
        public readonly string $language,
        public readonly string $totalSeats,
        public readonly string $availableSeats,
        public readonly string $remarks,
        public readonly array $ticketPrices,
    ) {}

    public function isEmpty(): bool
    {
        return $this->locationId === ''
            && $this->sessionDate === ''
            && $this->startTime === ''
            && $this->endTime === ''
            && $this->language === ''
            && $this->totalSeats === ''
            && $this->availableSeats === ''
            && $this->remarks === '';
    }
}
