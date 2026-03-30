<?php

namespace App\Models\Cms;

use App\Models\Session;
use App\Models\TicketType;

final class CmsEventSessionFormInput
{
    /**
     * @param int[] $artistIds
     * @param CmsEventTicketPriceFormInput[] $ticketPrices
     */
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $locationId = '',
        public readonly string $hallId = '',
        public readonly string $sessionDate = '',
        public readonly string $startTime = '',
        public readonly string $endTime = '',
        public readonly string $language = '',
        public readonly string $totalSeats = '',
        public readonly string $availableSeats = '',
        public readonly string $remarks = '',
        public readonly array $artistIds = [],
        public readonly array $ticketPrices = [],
    ) {}

    /**
     * @param TicketType[] $ticketTypes
     */
    // Builds one empty CMS session row with ticket-price slots for every known ticket type.
    public static function empty(array $ticketTypes): self
    {
        return new self(
            ticketPrices: array_map(
                static fn(TicketType $ticketType): CmsEventTicketPriceFormInput => CmsEventTicketPriceFormInput::empty($ticketType),
                $ticketTypes,
            ),
        );
    }

    /**
     * @param array<int, CmsEventTicketPriceFormInput> $ticketPricesByTypeId
     * @param TicketType[] $ticketTypes
     * @param int[] $artistIds
     */
    // Builds one CMS session row from the stored session and its typed ticket prices.
    public static function fromSession(Session $session, array $ticketPricesByTypeId, array $ticketTypes, array $artistIds = []): self
    {
        $ticketPrices = [];

        foreach ($ticketTypes as $ticketType) {
            $ticketTypeId = $ticketType->id ?? 0;
            $ticketPrices[] = $ticketPricesByTypeId[$ticketTypeId] ?? CmsEventTicketPriceFormInput::empty($ticketType);
        }

        return new self(
            id: $session->id,
            locationId: (string) $session->locationId,
            hallId: $session->hallId !== null ? (string) $session->hallId : '',
            sessionDate: $session->sessionDate,
            startTime: substr($session->startTime, 0, 5),
            endTime: substr($session->endTime, 0, 5),
            language: trim((string) ($session->language ?? '')),
            totalSeats: (string) $session->totalSeats,
            availableSeats: (string) $session->availableSeats,
            remarks: trim((string) ($session->remarks ?? '')),
            artistIds: self::parseIntList($artistIds),
            ticketPrices: $ticketPrices,
        );
    }

    /**
     * @param array<string, mixed> $request
     * @param array<int, TicketType> $ticketTypesById
     * @param TicketType[] $ticketTypes
     */
    // Builds one CMS session row from the posted nested event form payload.
    public static function fromRequest(array $request, array $ticketTypesById, array $ticketTypes): self
    {
        $ticketPricesByTypeId = [];

        foreach ((array) ($request['ticket_prices'] ?? []) as $ticketPriceRequest) {
            if (!is_array($ticketPriceRequest)) {
                continue;
            }

            $ticketPrice = CmsEventTicketPriceFormInput::fromRequest($ticketPriceRequest, $ticketTypesById);

            if ($ticketPrice->ticketTypeId !== null) {
                $ticketPricesByTypeId[$ticketPrice->ticketTypeId] = $ticketPrice;
            }
        }

        $ticketPrices = [];

        foreach ($ticketTypes as $ticketType) {
            $ticketTypeId = $ticketType->id ?? 0;
            $ticketPrices[] = $ticketPricesByTypeId[$ticketTypeId] ?? CmsEventTicketPriceFormInput::empty($ticketType);
        }

        return new self(
            id: self::parseNullableInt($request['id'] ?? null),
            locationId: trim((string) ($request['location_id'] ?? '')),
            hallId: trim((string) ($request['hall_id'] ?? '')),
            sessionDate: trim((string) ($request['session_date'] ?? '')),
            startTime: trim((string) ($request['start_time'] ?? '')),
            endTime: trim((string) ($request['end_time'] ?? '')),
            language: trim((string) ($request['language'] ?? '')),
            totalSeats: trim((string) ($request['total_seats'] ?? '')),
            availableSeats: trim((string) ($request['available_seats'] ?? '')),
            remarks: trim((string) ($request['remarks'] ?? '')),
            artistIds: self::parseIntList($request['artist_ids'] ?? []),
            ticketPrices: $ticketPrices,
        );
    }

    // Tells the CMS whether this session row is effectively empty and can be ignored safely.
    public function isEmpty(): bool
    {
        return $this->locationId === ''
            && $this->hallId === ''
            && $this->sessionDate === ''
            && $this->startTime === ''
            && $this->endTime === ''
            && $this->language === ''
            && $this->totalSeats === ''
            && $this->availableSeats === ''
            && $this->remarks === ''
            && $this->artistIds === []
            && $this->ticketPricesAreEmpty();
    }

    // Tells the CMS whether every nested ticket-price row is still blank.
    private function ticketPricesAreEmpty(): bool
    {
        foreach ($this->ticketPrices as $ticketPrice) {
            if (!$ticketPrice->isEmpty()) {
                return false;
            }
        }

        return true;
    }

    // Parses one nullable integer id from the nested CMS event form.
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }

    /**
     * @return int[]
     */
    // Parses one posted artist-id list for the dance session editor.
    private static function parseIntList(mixed $values): array
    {
        if (!is_array($values)) {
            return [];
        }

        $ids = [];

        foreach ($values as $value) {
            $stringValue = trim((string) $value);
            if ($stringValue !== '' && ctype_digit($stringValue)) {
                $ids[] = (int) $stringValue;
            }
        }

        return array_values(array_unique($ids));
    }
}
