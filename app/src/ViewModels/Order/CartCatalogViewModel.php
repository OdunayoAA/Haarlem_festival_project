<?php

namespace App\ViewModels\Order;

use App\Models\Commerce\Order\OrderCatalog;

final class CartCatalogViewModel
{
    /**
     * @param CartTicketOptionViewModel[] $ticketOptions
     * @param CartPassOptionViewModel[] $passOptions
     */
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $eventType,
        public readonly array $ticketOptions,
        public readonly array $passOptions,
    ) {}

    /**
     * Maps the typed order catalog into the cart page selection viewmodel.
     */
    public static function fromCatalog(OrderCatalog $catalog): self
    {
        return new self(
            eventId: $catalog->eventId,
            eventTitle: $catalog->eventTitle,
            eventType: $catalog->eventType,
            ticketOptions: array_map(
                static fn($option): CartTicketOptionViewModel => CartTicketOptionViewModel::fromOption($option),
                $catalog->ticketOptions
            ),
            passOptions: array_map(
                static fn($option): CartPassOptionViewModel => CartPassOptionViewModel::fromOption($option),
                $catalog->passOptions
            ),
        );
    }
}