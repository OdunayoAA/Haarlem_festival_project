<?php

namespace App\Services\Admin\Support;

use App\Exceptions\ConflictException;
use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Models\Database\Event\Session;
use App\Models\Database\Commerce\TicketPrice;
use App\Models\Database\Commerce\TicketType;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

final class EventSessionStore
{
    public static function createDefault(): self
    {
        return new self(new SessionRepository(), new TicketRepository(), new ArtistRepository(), new OrderItemRepository());
    }

    public function __construct(
        private ISessionRepository $sessionRepository,
        private ITicketRepository $ticketRepository,
        private IArtistRepository $artistRepository,
        private IOrderItemRepository $orderItemRepository,
    ) {}

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    // Maps the stored sessions into the new typed admin event rows. //
    public function forEvent(int $eventId, array $ticketTypes): array
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $prices = $this->ticketRepository->findPricingBySessionIds(array_map(static fn(Session $item): int => $item->id, $sessions));
        return array_map(fn(Session $session): AdminEventSessionInput => $this->mapSession($session, $ticketTypes, $prices[$session->id] ?? []), $sessions);
    }

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    // Syncs the submitted sessions, ticket prices, and dance artist links. //
    public function sync(int $eventId, array $sessions): void
    {
        $existing = $this->existingById($eventId);
        $requested = array_values(array_filter($sessions, static fn(AdminEventSessionInput $item): bool => !$item->isEmpty()));
        $this->deleteRemoved($existing, $this->requestedIds($requested));

        foreach ($requested as $session) {
            $storedId = $this->storeSession($eventId, $session, $existing[$session->id] ?? null);
            $this->artistRepository->replaceSessionArtists($storedId, $session->artistIds);
            $this->syncPrices($storedId, $session);
        }
    }

    /**
     * @param TicketType[] $ticketTypes
     * @param TicketPrice[] $prices
     */
    // Maps one stored session and its prices into the admin form row. //
    private function mapSession(Session $session, array $ticketTypes, array $prices): AdminEventSessionInput
    {
        $priceMap = [];

        foreach ($prices as $price) {
            $priceMap[$price->ticketTypeId] = $price;
        }

        return new AdminEventSessionInput(
            id: $session->id,
            locationId: (string) $session->locationId,
            hallId: $session->hallId !== null ? (string) $session->hallId : '',
            sessionDate: $session->sessionDate,
            startTime: substr($session->startTime, 0, 5),
            endTime: substr($session->endTime, 0, 5),
            language: (string) ($session->language ?? ''),
            totalSeats: (string) $session->totalSeats,
            availableSeats: (string) $session->availableSeats,
            remarks: (string) ($session->remarks ?? ''),
            ticketPrices: $this->mapPrices($ticketTypes, $priceMap),
            artistIds: $this->artistRepository->findArtistIdsBySessionId($session->id),
        );
    }

    /**
     * @param TicketType[] $ticketTypes
     * @param array<int, TicketPrice> $priceMap
     * @return AdminEventTicketPriceInput[]
     */
    // Maps the DB ticket types and stored prices into the fixed ticket price rows. //
    private function mapPrices(array $ticketTypes, array $priceMap): array
    {
        return array_map(
            static fn(TicketType $type): AdminEventTicketPriceInput => new AdminEventTicketPriceInput(
                ticketTypeId: (int) ($type->id ?? 0),
                ticketTypeName: $type->name,
                price: isset($priceMap[$type->id ?? 0]) ? (string) $priceMap[$type->id ?? 0]->price : '',
                discount: isset($priceMap[$type->id ?? 0]) ? (string) $priceMap[$type->id ?? 0]->discount : '',
            ),
            $ticketTypes,
        );
    }

    /**
     * @return array<int, Session>
     */
    // Loads the current event sessions keyed by id. //
    private function existingById(int $eventId): array
    {
        $items = [];

        foreach ($this->sessionRepository->findByEventId($eventId) as $session) {
            $items[$session->id] = $session;
        }

        return $items;
    }

    /**
     * @param AdminEventSessionInput[] $sessions
     * @return int[]
     */
    // Loads the submitted non-empty session ids. //
    private function requestedIds(array $sessions): array
    {
        return array_values(array_filter(array_map(static fn(AdminEventSessionInput $item): ?int => $item->id, $sessions)));
    }

    /**
     * @param array<int, Session> $existing
     * @param int[] $requestedIds
     */
    // Deletes removed sessions that do not have sold ticket prices. //
    private function deleteRemoved(array $existing, array $requestedIds): void
    {
        foreach ($existing as $sessionId => $session) {
            if (!in_array($sessionId, $requestedIds, true)) {
                $this->deleteSession($sessionId);
            }
        }
    }

    // Deletes one session after guarding sold prices. //
    private function deleteSession(int $sessionId): void
    {
        $priceIds = array_map(static fn(TicketPrice $item): int => $item->id, $this->pricesByType($sessionId));

        if ($this->orderItemRepository->existsForTicketPriceIds($priceIds)) {
            throw new ConflictException('You cannot remove a session that already has sold tickets.');
        }

        $this->ticketRepository->deleteBySessionId($sessionId);
        $this->artistRepository->replaceSessionArtists($sessionId, []);
        $this->sessionRepository->delete($sessionId);
    }

    // Stores one submitted session and returns its id. //
    private function storeSession(int $eventId, AdminEventSessionInput $input, ?Session $existing): int
    {
        $session = new Session(
            id: $existing?->id ?? 0,
            eventId: $eventId,
            locationId: (int) $input->locationId,
            hallId: $input->hallId !== '' ? (int) $input->hallId : null,
            chefId: null,
            sessionDate: $input->sessionDate,
            startTime: $input->startTime,
            endTime: $input->endTime,
            language: $input->language !== '' ? $input->language : null,
            totalSeats: (int) $input->totalSeats,
            availableSeats: $input->availableSeats !== '' ? (int) $input->availableSeats : (int) $input->totalSeats,
            remarks: $input->remarks !== '' ? $input->remarks : null,
            createdAt: $existing?->createdAt,
        );

        return $existing === null ? $this->sessionRepository->create($session) : ($this->sessionRepository->update($session) ? $existing->id : $existing->id);
    }

    /**
     * @return array<int, TicketPrice>
     */
    // Loads the stored session prices keyed by ticket type id. //
    private function pricesByType(int $sessionId): array
    {
        $items = [];

        foreach ($this->ticketRepository->findPricingBySessionIds([$sessionId])[$sessionId] ?? [] as $price) {
            $items[$price->ticketTypeId] = $price;
        }

        return $items;
    }

    // Syncs the submitted ticket prices for one stored session. //
    private function syncPrices(int $sessionId, AdminEventSessionInput $session): void
    {
        $stored = $this->pricesByType($sessionId);
        $requested = $this->requestedPrices($session->ticketPrices);
        $this->deleteRemovedPrices($stored, $requested);

        foreach ($requested as $ticketTypeId => $price) {
            $this->storePrice($sessionId, $ticketTypeId, $price, $stored[$ticketTypeId] ?? null);
        }
    }

    /**
     * @param AdminEventTicketPriceInput[] $prices
     * @return array<int, AdminEventTicketPriceInput>
     */
    // Loads the submitted non-empty prices keyed by ticket type id. //
    private function requestedPrices(array $prices): array
    {
        $items = [];

        foreach ($prices as $price) {
            if ($price->price !== '' || $price->discount !== '') {
                $items[$price->ticketTypeId] = $price;
            }
        }

        return $items;
    }

    /**
     * @param array<int, TicketPrice> $stored
     * @param array<int, AdminEventTicketPriceInput> $requested
     */
    // Deletes removed unsold ticket prices. //
    private function deleteRemovedPrices(array $stored, array $requested): void
    {
        foreach ($stored as $ticketTypeId => $price) {
            if (!isset($requested[$ticketTypeId])) {
                $this->deletePrice($price);
            }
        }
    }

    // Deletes one ticket price after guarding sold order lines. //
    private function deletePrice(TicketPrice $price): void
    {
        if ($this->orderItemRepository->existsForTicketPriceIds([$price->id])) {
            throw new ConflictException('You cannot remove a ticket price that already has sold tickets.');
        }

        $this->ticketRepository->deletePrice($price->id);
    }

    // Stores one submitted ticket price. //
    private function storePrice(int $sessionId, int $ticketTypeId, AdminEventTicketPriceInput $input, ?TicketPrice $existing): void
    {
        $price = new TicketPrice(
            id: $existing?->id ?? 0,
            sessionId: $sessionId,
            ticketTypeId: $ticketTypeId,
            price: (float) $input->price,
            discount: $input->discount !== '' ? (float) $input->discount : 0.0,
        );

        $existing === null ? $this->ticketRepository->createPrice($price) : $this->ticketRepository->updatePrice($price);
    }
}
