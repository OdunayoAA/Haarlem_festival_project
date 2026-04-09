<?php

namespace App\Models\Commerce\Order;

final class OrderCatalog
{
    /**
     * @param OrderCatalogSessionOption[] $sessions
     * @param OrderCatalogTicketOption[] $ticketOptions
     * @param OrderCatalogPassOption[] $passOptions
     */
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $eventSlug,
        public readonly string $eventType,
        public readonly array $sessions,
        public readonly array $ticketOptions,
        public readonly array $passOptions,
    ) {}
}
