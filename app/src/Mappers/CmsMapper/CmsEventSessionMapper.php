<?php

namespace App\Mappers\CmsMapper;

use App\Exceptions\CmsEventException;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Models\FestivalPass;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\TicketType;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Ticket\ITicketRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Services\Artist\IArtistService;

final class CmsEventSessionMapper
{
    public function __construct(
        private ISessionRepository $sessionRepository,
        private ITicketRepository $ticketRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private IArtistService $artistService,
        private \App\Repositories\Order\IOrderItemRepository $orderItemRepository,
    ) {}

    /**
     * @return CmsEventSessionFormInput[]
     */
    // Maps the stored sessions and ticket prices for one event into the typed CMS form rows.
    public function mapSessionsForEvent(int $eventId): array
    {
        $ticketTypes = $this->ticketTypeRepository->findAll();
        $ticketTypeNamesById = $this->ticketTypeNamesById($ticketTypes);
        $sessions = $this->sessionRepository->findByEventId($eventId);
        $sessionIds = array_map(static fn(Session $session): int => $session->id, $sessions);
        $pricingBySessionId = $this->ticketRepository->findPricingBySessionIds($sessionIds);
        $items = [];

        foreach ($sessions as $session) {
            $ticketPricesByTypeId = [];

            foreach ($pricingBySessionId[$session->id] ?? [] as $ticketPrice) {
                $ticketPricesByTypeId[$ticketPrice->ticketTypeId] = CmsEventTicketPriceFormInput::fromTicketPrice(
                    $ticketPrice,
                    $ticketTypeNamesById[$ticketPrice->ticketTypeId] ?? ''
                );
            }

            $items[] = CmsEventSessionFormInput::fromSession(
                $session,
                $ticketPricesByTypeId,
                $ticketTypes,
                $this->artistService->findArtistIdsBySessionId($session->id),
            );
        }

        return $items;
    }

    /**
     * @return CmsEventPassFormInput[]
     */
    // Maps the stored shared festival passes for one event type into typed CMS pass rows.
    public function mapPassesForEventType(int $eventTypeId): array
    {
        return array_map(
            static fn(FestivalPass $festivalPass): CmsEventPassFormInput => CmsEventPassFormInput::fromFestivalPass($festivalPass),
            $this->festivalPassRepository->findByEventTypeId($eventTypeId),
        );
    }

    /**
     * @param CmsEventSessionFormInput[] $requestedSessions
     */
    // Syncs the requested CMS session rows and their pricing against the stored event sessions.
    public function syncSessions(int $eventId, array $requestedSessions): void
    {
        $existingSessions = $this->sessionRepository->findByEventId($eventId);
        $existingSessionsById = [];

        foreach ($existingSessions as $session) {
            $existingSessionsById[$session->id] = $session;
        }

        $filteredSessions = array_values(array_filter(
            $requestedSessions,
            static fn(CmsEventSessionFormInput $session): bool => !$session->isEmpty(),
        ));
        $requestedIds = array_values(array_filter(
            array_map(static fn(CmsEventSessionFormInput $session): ?int => $session->id, $filteredSessions),
            static fn(?int $id): bool => $id !== null,
        ));

        foreach ($existingSessionsById as $existingSessionId => $existingSession) {
            if (!in_array($existingSessionId, $requestedIds, true)) {
                $this->ticketRepository->deleteBySessionId($existingSessionId);
                $this->artistService->replaceSessionArtists($existingSessionId, []);
                $this->sessionRepository->delete($existingSessionId);
            }
        }

        foreach ($filteredSessions as $sessionInput) {
            $existingSession = $sessionInput->id !== null ? ($existingSessionsById[$sessionInput->id] ?? null) : null;

            if ($sessionInput->id !== null && $existingSession === null) {
                throw new CmsEventException('A submitted session could not be matched to this event.');
            }

            $sessionModel = $this->mapSession($sessionInput, $eventId, $existingSession);
            $sessionId = $existingSession !== null
                ? $existingSession->id
                : $this->sessionRepository->create($sessionModel);

            if ($existingSession !== null) {
                $this->sessionRepository->update($sessionModel);
            }

            $this->artistService->replaceSessionArtists($sessionId, $sessionInput->artistIds);
            $this->syncTicketPrices($sessionId, $sessionInput);
        }
    }

    /**
     * @param CmsEventPassFormInput[] $requestedPasses
     */
    // Syncs the requested CMS festival passes against the stored shared event-type passes.
    public function syncPasses(int $eventTypeId, array $requestedPasses): void
    {
        $existingPasses = $this->festivalPassRepository->findByEventTypeId($eventTypeId);
        $existingPassesById = [];

        foreach ($existingPasses as $festivalPass) {
            $existingPassesById[$festivalPass->id] = $festivalPass;
        }

        $filteredPasses = array_values(array_filter(
            $requestedPasses,
            static fn(CmsEventPassFormInput $festivalPass): bool => !$festivalPass->isEmpty(),
        ));
        $requestedIds = array_values(array_filter(
            array_map(static fn(CmsEventPassFormInput $festivalPass): ?int => $festivalPass->id, $filteredPasses),
            static fn(?int $id): bool => $id !== null,
        ));

        foreach ($existingPassesById as $existingPassId => $festivalPass) {
            if (!in_array($existingPassId, $requestedIds, true)) {
                $this->festivalPassRepository->delete($existingPassId);
            }
        }

        foreach ($filteredPasses as $festivalPassInput) {
            $existingPass = $festivalPassInput->id !== null ? ($existingPassesById[$festivalPassInput->id] ?? null) : null;

            if ($festivalPassInput->id !== null && $existingPass === null) {
                throw new CmsEventException('A submitted festival pass could not be matched to this event type.');
            }

            $festivalPassModel = $this->mapFestivalPass($festivalPassInput, $eventTypeId, $existingPass);

            if ($existingPass !== null) {
                $this->festivalPassRepository->update($festivalPassModel);
                continue;
            }

            $this->festivalPassRepository->create($festivalPassModel);
        }
    }

    /**
     * @return TicketType[]
     */
    // Loads the ticket types used by the shared CMS event editor.
    public function getTicketTypes(): array
    {
        return $this->ticketTypeRepository->findAll();
    }

    /**
     * @param TicketType[] $ticketTypes
     * @return array<int, string>
     */
    // Builds the ticket-type lookup used when mapping nested ticket-price rows.
    private function ticketTypeNamesById(array $ticketTypes): array
    {
        $namesById = [];

        foreach ($ticketTypes as $ticketType) {
            if ($ticketType->id !== null) {
                $namesById[$ticketType->id] = $ticketType->name;
            }
        }

        return $namesById;
    }

    // Maps one typed CMS session row into the stored shared session model.
    private function mapSession(CmsEventSessionFormInput $sessionInput, int $eventId, ?Session $existingSession): Session
    {
        $totalSeats = (int) $sessionInput->totalSeats;
        $availableSeats = $sessionInput->availableSeats !== '' ? (int) $sessionInput->availableSeats : $totalSeats;

        return new Session(
            id: $existingSession?->id ?? 0,
            eventId: $eventId,
            locationId: (int) $sessionInput->locationId,
            hallId: $sessionInput->hallId !== '' ? (int) $sessionInput->hallId : null,
            chefId: $existingSession?->chefId,
            sessionDate: $sessionInput->sessionDate,
            startTime: $this->normalizeTime($sessionInput->startTime),
            endTime: $this->normalizeTime($sessionInput->endTime),
            language: $sessionInput->language !== '' ? $sessionInput->language : null,
            totalSeats: $totalSeats,
            availableSeats: $availableSeats,
            remarks: $sessionInput->remarks !== '' ? $sessionInput->remarks : null,
            createdAt: $existingSession?->createdAt,
        );
    }

    // Replaces the stored ticket prices for one session while preserving the existing sold row ids.
    private function syncTicketPrices(int $sessionId, CmsEventSessionFormInput $sessionInput): void
    {
        $existingPricesByTypeId = $this->existingPricesByTypeId($sessionId);
        $requestedPricesByTypeId = $this->requestedPricesByTypeId($sessionInput);
        $this->deleteRemovedTicketPrices($existingPricesByTypeId, $requestedPricesByTypeId);
        $this->storeRequestedTicketPrices($sessionId, $existingPricesByTypeId, $requestedPricesByTypeId);
    }

    // Deletes one removed session only when none of its ticket prices have already been sold.
    private function deleteRemovedSession(int $sessionId): void
    {
        $ticketPriceIds = array_map(
            static fn(TicketPrice $ticketPrice): int => $ticketPrice->id,
            $this->existingPricesByTypeId($sessionId),
        );

        if ($this->hasSoldTicketPrices($ticketPriceIds)) {
            throw new CmsEventException('You cannot remove a session that already has sold tickets.');
        }

        $this->ticketRepository->deleteBySessionId($sessionId);
        $this->artistService->replaceSessionArtists($sessionId, []);
        $this->sessionRepository->delete($sessionId);
    }

    /**
     * @return array<int, TicketPrice>
     */
    // Loads the stored ticket prices for one session keyed by ticket type so sold ids can be preserved.
    private function existingPricesByTypeId(int $sessionId): array
    {
        $pricesByTypeId = [];

        foreach ($this->ticketRepository->findPricingBySessionIds([$sessionId])[$sessionId] ?? [] as $ticketPrice) {
            $pricesByTypeId[$ticketPrice->ticketTypeId] = $ticketPrice;
        }

        return $pricesByTypeId;
    }

    /**
     * @return array<int, CmsEventTicketPriceFormInput>
     */
    // Loads the submitted non-empty ticket-price rows keyed by ticket type.
    private function requestedPricesByTypeId(CmsEventSessionFormInput $sessionInput): array
    {
        $pricesByTypeId = [];

        foreach ($sessionInput->ticketPrices as $ticketPriceInput) {
            if ($ticketPriceInput->isEmpty() || $ticketPriceInput->ticketTypeId === null) {
                continue;
            }

            $pricesByTypeId[$ticketPriceInput->ticketTypeId] = $ticketPriceInput;
        }

        return $pricesByTypeId;
    }

    /**
     * @param array<int, TicketPrice> $existingPricesByTypeId
     * @param array<int, CmsEventTicketPriceFormInput> $requestedPricesByTypeId
     */
    // Deletes the stored ticket-price rows that were removed from the CMS when they have not been sold.
    private function deleteRemovedTicketPrices(array $existingPricesByTypeId, array $requestedPricesByTypeId): void
    {
        $removedPrices = array_filter(
            $existingPricesByTypeId,
            static fn(TicketPrice $ticketPrice): bool => !isset($requestedPricesByTypeId[$ticketPrice->ticketTypeId]),
        );
        $removedIds = array_map(static fn(TicketPrice $ticketPrice): int => $ticketPrice->id, $removedPrices);

        if ($this->hasSoldTicketPrices($removedIds)) {
            throw new CmsEventException('You cannot remove a ticket price that already has sold tickets.');
        }

        foreach ($removedIds as $ticketPriceId) {
            $this->ticketRepository->deletePrice($ticketPriceId);
        }
    }

    /**
     * @param array<int, TicketPrice> $existingPricesByTypeId
     * @param array<int, CmsEventTicketPriceFormInput> $requestedPricesByTypeId
     */
    // Stores the submitted ticket-price rows while preserving the existing sold row ids.
    private function storeRequestedTicketPrices(int $sessionId, array $existingPricesByTypeId, array $requestedPricesByTypeId): void
    {
        foreach ($requestedPricesByTypeId as $ticketTypeId => $ticketPriceInput) {
            $this->storeRequestedTicketPrice($sessionId, $ticketTypeId, $ticketPriceInput, $existingPricesByTypeId[$ticketTypeId] ?? null);
        }
    }

    // Stores one submitted ticket-price row by updating the existing row or creating a new one.
    private function storeRequestedTicketPrice(int $sessionId, int $ticketTypeId, CmsEventTicketPriceFormInput $ticketPriceInput, ?TicketPrice $existingPrice): void
    {
        $ticketPrice = new TicketPrice(
            id: $existingPrice?->id ?? 0,
            sessionId: $sessionId,
            ticketTypeId: $ticketTypeId,
            price: (float) $ticketPriceInput->price,
            discount: $ticketPriceInput->discount !== '' ? (float) $ticketPriceInput->discount : 0.0,
            ticketType: $ticketPriceInput->ticketTypeName !== '' ? $ticketPriceInput->ticketTypeName : null,
        );

        if ($existingPrice !== null) {
            $this->ticketRepository->updatePrice($ticketPrice);
            return;
        }

        $this->ticketRepository->createPrice($ticketPrice);
    }

    /**
     * @param int[] $ticketPriceIds
     */
    // Tells the CMS whether one of the selected ticket prices already has sold order lines.
    private function hasSoldTicketPrices(array $ticketPriceIds): bool
    {
        return $this->orderItemRepository->existsForTicketPriceIds($ticketPriceIds);
    }

    // Maps one typed CMS festival-pass row into the stored shared pass model.
    private function mapFestivalPass(CmsEventPassFormInput $festivalPassInput, int $eventTypeId, ?FestivalPass $existingPass): FestivalPass
    {
        return new FestivalPass(
            id: $existingPass?->id ?? 0,
            eventTypeId: $eventTypeId,
            title: $festivalPassInput->title,
            subtitle: $festivalPassInput->subtitle !== '' ? $festivalPassInput->subtitle : null,
            description: $festivalPassInput->description !== '' ? $festivalPassInput->description : null,
            price: (float) $festivalPassInput->price,
            badgeText: $festivalPassInput->badgeText !== '' ? $festivalPassInput->badgeText : null,
            disclaimer: $festivalPassInput->disclaimer !== '' ? $festivalPassInput->disclaimer : null,
            imageUrl: $festivalPassInput->imageUrl !== '' ? $festivalPassInput->imageUrl : null,
            buttonText: $festivalPassInput->buttonText !== '' ? $festivalPassInput->buttonText : null,
            sortOrder: (int) $festivalPassInput->sortOrder,
        );
    }

    // Normalizes one time value into the DB format expected by the shared session table.
    private function normalizeTime(string $value): string
    {
        return strlen($value) === 5 ? $value . ':00' : $value;
    }
}

