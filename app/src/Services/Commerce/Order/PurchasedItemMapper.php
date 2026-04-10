<?php

namespace App\Services\Commerce\Order;

use App\Models\Database\Event\Event;
use App\Models\Database\Event\EventType;
use App\Models\Database\Commerce\FestivalPass;
use App\Models\Database\Venue\Location;
use App\Models\Commerce\Order\PurchasedItem;
use App\Models\Commerce\Order\PurchasedItemType;
use App\Models\Database\Commerce\OrderItem;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;

final class PurchasedItemMapper
{
    /**
     * @param OrderItem[] $orderItems
     * @param array<int, TicketPrice> $ticketPricesById
     * @param array<int, Session> $sessionsById
     * @param array<int, Event> $eventsById
     * @param array<int, Location> $locationsById
     * @param array<int, FestivalPass> $festivalPassesById
     * @param array<int, EventType> $eventTypesById
     * @return PurchasedItem[]
     */
    // Maps stored order items into readable purchased items. //
    // Uses no extra mapper dependencies. //
    public function mapOrderItemsToPurchasedItems(
        array $orderItems,
        array $ticketPricesById,
        array $sessionsById,
        array $eventsById,
        array $locationsById,
        array $festivalPassesById,
        array $eventTypesById,
    ): array {
        $purchasedItems = [];

        foreach ($orderItems as $orderItem) {
            $purchasedItems[] = $orderItem->ticketPriceId !== null
                ? $this->mapTicketItem($orderItem, $ticketPricesById, $sessionsById, $eventsById, $locationsById)
                : $this->mapFestivalPassItem($orderItem, $festivalPassesById, $eventTypesById);
        }

        return array_values(array_filter($purchasedItems));
    }

    /**
     * @param array<int, TicketPrice> $ticketPricesById
     * @param array<int, Session> $sessionsById
     * @param array<int, Event> $eventsById
     * @param array<int, Location> $locationsById
     */
    // Maps one ticket-based order item into a readable purchased item. //
    // Uses no extra mapper dependencies. //
    private function mapTicketItem(
        OrderItem $orderItem,
        array $ticketPricesById,
        array $sessionsById,
        array $eventsById,
        array $locationsById,
    ): ?PurchasedItem {
        $ticketPrice = $ticketPricesById[$orderItem->ticketPriceId ?? 0] ?? null;
        $session = $ticketPrice !== null ? ($sessionsById[$ticketPrice->sessionId] ?? null) : null;
        $event = $session !== null ? ($eventsById[$session->eventId] ?? null) : null;

        if ($ticketPrice === null || $session === null || $event === null) {
            return null;
        }

        $isReservation = $orderItem->adults > 0 || $orderItem->children > 0 || $orderItem->dietary !== null;

        return new PurchasedItem(
            orderItemId: $orderItem->id ?? 0,
            type: PurchasedItemType::Ticket,
            eventTitle: $event->title,
            eventSlug: $event->slug,
            eventType: (string) ($event->eventTypeName ?? ''),
            lineTitle: (string) ($ticketPrice->ticketType ?? 'Ticket'),
            lineSubtitle: $this->sessionLabel($session, $locationsById),
            quantity: $orderItem->quantity,
            unitPrice: $orderItem->unitPrice,
            lineTotal: $orderItem->unitPrice * $orderItem->quantity,
            sessionId: $session->id,
            ticketPriceId: $ticketPrice->id,
            availableSeats: $session->availableSeats,
            totalSeats: $session->totalSeats,
            isReservation: $isReservation,
            adults: $orderItem->adults,
            children: $orderItem->children,
            dietary: $orderItem->dietary,
        );
    }

    /**
     * @param array<int, FestivalPass> $festivalPassesById
     * @param array<int, EventType> $eventTypesById
     */
    // Maps one festival-pass order item into a readable purchased item. //
    // Uses no extra mapper dependencies. //
    private function mapFestivalPassItem(OrderItem $orderItem, array $festivalPassesById, array $eventTypesById): ?PurchasedItem
    {
        $festivalPass = $festivalPassesById[$orderItem->festivalPassId ?? 0] ?? null;

        if ($festivalPass === null) {
            return null;
        }

        $eventTypeName = $eventTypesById[$festivalPass->eventTypeId]->name ?? 'Festival';

        return new PurchasedItem(
            orderItemId: $orderItem->id ?? 0,
            type: PurchasedItemType::FestivalPass,
            eventTitle: $eventTypeName,
            eventSlug: strtolower($eventTypeName),
            eventType: $eventTypeName,
            lineTitle: $festivalPass->title,
            lineSubtitle: (string) ($festivalPass->subtitle ?? ''),
            quantity: $orderItem->quantity,
            unitPrice: $orderItem->unitPrice,
            lineTotal: $orderItem->unitPrice * $orderItem->quantity,
            festivalPassId: $festivalPass->id,
            availableSeats: null,
            totalSeats: null,
        );
    }

    /** @param array<int, Location> $locationsById */
    // Formats one readable session label for ticket items. //
    // Uses no extra mapper dependencies. //
    private function sessionLabel(Session $session, array $locationsById): string
    {
        $date = new \DateTimeImmutable($session->sessionDate);
        $locationName = $locationsById[$session->locationId]->name ?? 'Venue';

        return implode(' - ', [
            $date->format('D d M Y'),
            substr($session->startTime, 0, 5) . ' - ' . substr($session->endTime, 0, 5),
            $locationName,
        ]);
    }
}
