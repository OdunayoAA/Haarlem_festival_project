<?php

namespace App\Services\Session;

use App\Exceptions\ConflictException;
use App\Models\Admin\Event\AdminEventSessionInput;
use App\Models\Admin\Event\AdminEventTicketPriceInput;
use App\Models\Database\Commerce\TicketPrice;
use App\Models\Database\Commerce\TicketType;
use App\Models\Database\Event\Session;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Order\IOrderItemRepository;
use App\Repositories\Order\OrderItemRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\Ticket\TicketRepository;

class SessionService implements ISessionService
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

    public function findGroupedByEventIds(array $eventIds, int $limit = 3): array
    {
        return $this->sessionRepository->findByEventIdsGrouped($eventIds, $limit);
    }

    public function findByEventIdWithLocation(int $eventId): array
    {
        return $this->sessionRepository->findByEventId($eventId);
    }

    public function findByEventIdWithLocationAndHall(int $eventId): array
    {
        return $this->sessionRepository->findByEventId($eventId);
    }

    public function create(Session $session): int
    {
        return $this->sessionRepository->create($session);
    }

    public function update(Session $session): bool
    {
        return $this->sessionRepository->update($session);
    }

    public function delete(int $id): bool
    {
        return $this->sessionRepository->delete($id);
    }

    public function deleteByEventId(int $eventId): bool
    {
        return $this->sessionRepository->deleteByEventId($eventId);
    }

    // Loads the Jazz admin session rows. //
    public function findJazzSessions(int $eventId, array $ticketTypes): array
    {
        return $this->findAdminSessions($eventId, $ticketTypes);
    }

    // Loads the Story admin session rows. //
    public function findStorySessions(int $eventId, array $ticketTypes): array
    {
        return $this->findAdminSessions($eventId, $ticketTypes);
    }

    // Loads the Yummy admin session rows. //
    public function findYummySessions(int $eventId, array $ticketTypes): array
    {
        return $this->findAdminSessions($eventId, $ticketTypes);
    }

    // Loads the History admin session rows. //
    public function findHistorySessions(int $eventId, array $ticketTypes): array
    {
        return $this->findAdminSessions($eventId, $ticketTypes);
    }

    // Loads the Dance admin session rows. //
    public function findDanceSessions(int $eventId, array $ticketTypes): array
    {
        return $this->findAdminSessions($eventId, $ticketTypes, true);
    }

    // Saves the Jazz admin session rows. //
    public function saveJazzSessions(int $eventId, array $sessions): void
    {
        $this->saveAdminSessions($eventId, $sessions);
    }

    // Saves the Story admin session rows. //
    public function saveStorySessions(int $eventId, array $sessions): void
    {
        $this->saveAdminSessions($eventId, $sessions);
    }

    // Saves the Yummy admin session rows. //
    public function saveYummySessions(int $eventId, array $sessions): void
    {
        $this->saveAdminSessions($eventId, $sessions);
    }

    // Saves the History admin session rows. //
    public function saveHistorySessions(int $eventId, array $sessions): void
    {
        $this->saveAdminSessions($eventId, $sessions);
    }

    // Saves the Dance admin session rows. //
    public function saveDanceSessions(int $eventId, array $sessions): void
    {
        $this->saveAdminSessions($eventId, $sessions, true);
    }

    /**
     * @param TicketType[] $ticketTypes
     * @return AdminEventSessionInput[]
     */
    // Loads one admin session collection from the shared DB. //
    private function findAdminSessions(int $eventId, array $ticketTypes, bool $withArtists = false): array
    {
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $prices = $this->ticketRepository->findTicketPricesBySessionIds(array_map(static fn(Session $item): int => $item->id, $sessions));
        return array_map(fn(Session $session): AdminEventSessionInput => $this->mapAdminSession($session, $ticketTypes, $prices[$session->id] ?? [], $withArtists), $sessions);
    }

    /**
     * @param AdminEventSessionInput[] $sessions
     */
    // Saves one admin session collection into the shared DB. //
    private function saveAdminSessions(int $eventId, array $sessions, bool $withArtists = false): void
    {
        $existing = $this->existingById($eventId);
        $requested = array_values(array_filter($sessions, static fn(AdminEventSessionInput $item): bool => !$item->isEmpty()));
        $this->deleteRemovedSessions($existing, $this->requestedIds($requested));

        foreach ($requested as $session) {
            $sessionId = $this->storeAdminSession($eventId, $session, $this->existingSession($existing, $session->id));
            $this->syncSessionArtists($sessionId, $session, $withArtists);
            $this->syncSessionPrices($sessionId, $session);
        }
    }

    /**
     * @param TicketType[] $ticketTypes
     * @param TicketPrice[] $prices
     */
    // Maps one stored session into the admin event row. //
    private function mapAdminSession(Session $session, array $ticketTypes, array $prices, bool $withArtists): AdminEventSessionInput
    {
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
            ticketPrices: $this->mapAdminPrices($ticketTypes, $this->pricesByTypeId($prices)),
            artistIds: $withArtists ? $this->artistRepository->findArtistIdsBySessionId($session->id) : [],
        );
    }

    /**
     * @param TicketType[] $ticketTypes
     * @param array<int, TicketPrice> $prices
     * @return AdminEventTicketPriceInput[]
     */
    // Maps the ticket prices into admin ticket rows. //
    private function mapAdminPrices(array $ticketTypes, array $prices): array
    {
        return array_map(fn(TicketType $type): AdminEventTicketPriceInput => new AdminEventTicketPriceInput((int) ($type->id ?? 0), $type->name, isset($prices[$type->id ?? 0]) ? (string) $prices[$type->id ?? 0]->price : '', isset($prices[$type->id ?? 0]) ? (string) $prices[$type->id ?? 0]->discount : ''), $ticketTypes);
    }

    /**
     * @param TicketPrice[] $prices
     * @return array<int, TicketPrice>
     */
    // Keys the stored prices by ticket type id. //
    private function pricesByTypeId(array $prices): array
    {
        $items = [];

        foreach ($prices as $price) {
            $items[$price->ticketTypeId] = $price;
        }

        return $items;
    }

    /**
     * @return array<int, Session>
     */
    // Loads the stored event sessions keyed by id. //
    private function existingById(int $eventId): array
    {
        $items = [];

        foreach ($this->sessionRepository->findByEventId($eventId) as $session) {
            $items[$session->id] = $session;
        }

        return $items;
    }

    /**
     * @param array<int, Session> $existing
     */
    // Loads one existing stored session safely when the submitted row already has an id. //
    private function existingSession(array $existing, ?int $sessionId): ?Session
    {
        return $sessionId === null ? null : ($existing[$sessionId] ?? null);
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
    // Deletes removed sessions that are no longer posted. //
    private function deleteRemovedSessions(array $existing, array $requestedIds): void
    {
        foreach (array_keys($existing) as $sessionId) {
            if (!in_array($sessionId, $requestedIds, true)) {
                $this->deleteAdminSession($sessionId);
            }
        }
    }

    // Deletes one admin session after guarding sold ticket prices. //
    private function deleteAdminSession(int $sessionId): void
    {
        $priceIds = array_keys($this->storedPriceRows($sessionId));

        if ($this->orderItemRepository->hasOrderItemsForTicketPriceIds($priceIds)) {
            throw new ConflictException('You cannot remove a session that already has sold tickets.');
        }

        $this->ticketRepository->deleteBySessionId($sessionId);
        $this->artistRepository->replaceSessionArtists($sessionId, []);
        $this->sessionRepository->delete($sessionId);
    }

    // Stores one posted admin session row and returns its id. //
    private function storeAdminSession(int $eventId, AdminEventSessionInput $input, ?Session $existing): int
    {
        $session = new Session(id: $existing?->id ?? 0, eventId: $eventId, locationId: (int) $input->locationId, hallId: $input->hallId !== '' ? (int) $input->hallId : null, chefId: null, sessionDate: $input->sessionDate, startTime: $input->startTime, endTime: $input->endTime, language: $input->language !== '' ? $input->language : null, totalSeats: (int) $input->totalSeats, availableSeats: $input->availableSeats !== '' ? (int) $input->availableSeats : (int) $input->totalSeats, remarks: $input->remarks !== '' ? $input->remarks : null, createdAt: $existing?->createdAt);
        return $existing === null ? $this->sessionRepository->create($session) : ($this->sessionRepository->update($session) ? $existing->id : $existing->id);
    }

    // Syncs the stored artist links for one posted session row. //
    private function syncSessionArtists(int $sessionId, AdminEventSessionInput $session, bool $withArtists): void
    {
        $this->artistRepository->replaceSessionArtists($sessionId, $withArtists ? $session->artistIds : []);
    }

    /**
     * @return array<int, TicketPrice>
     */
    // Loads the stored ticket prices keyed by ticket type id. //
    private function storedPriceRows(int $sessionId): array
    {
        return $this->pricesByTypeId($this->ticketRepository->findTicketPricesBySessionIds([$sessionId])[$sessionId] ?? []);
    }

    // Syncs the posted ticket price rows for one session. //
    private function syncSessionPrices(int $sessionId, AdminEventSessionInput $session): void
    {
        $stored = $this->storedPriceRows($sessionId);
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
    // Loads the posted non-empty price rows keyed by ticket type id. //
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
    // Deletes price rows that are no longer posted. //
    private function deleteRemovedPrices(array $stored, array $requested): void
    {
        foreach ($stored as $ticketTypeId => $price) {
            if (!isset($requested[$ticketTypeId])) {
                $this->deletePrice($price);
            }
        }
    }

    // Deletes one ticket price after guarding sold tickets. //
    private function deletePrice(TicketPrice $price): void
    {
        if ($this->orderItemRepository->hasOrderItemsForTicketPriceIds([$price->id])) {
            throw new ConflictException('You cannot remove a ticket price that already has sold tickets.');
        }

        $this->ticketRepository->deletePrice($price->id);
    }

    // Stores one posted ticket price row. //
    private function storePrice(int $sessionId, int $ticketTypeId, AdminEventTicketPriceInput $input, ?TicketPrice $existing): void
    {
        $price = new TicketPrice(id: $existing?->id ?? 0, sessionId: $sessionId, ticketTypeId: $ticketTypeId, price: (float) $input->price, discount: $input->discount !== '' ? (float) $input->discount : 0.0);
        $existing === null ? $this->ticketRepository->createPrice($price) : $this->ticketRepository->updatePrice($price);
    }
}

