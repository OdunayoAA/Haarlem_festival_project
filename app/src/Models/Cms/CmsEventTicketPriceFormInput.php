<?php

namespace App\Models\Cms;

use App\Models\TicketPrice;
use App\Models\TicketType;

final class CmsEventTicketPriceFormInput
{
    public function __construct(
        public readonly ?int $ticketTypeId = null,
        public readonly string $ticketTypeName = '',
        public readonly string $price = '',
        public readonly string $discount = '',
    ) {}

    // Builds one empty CMS ticket-price row for the requested ticket type.
    public static function empty(TicketType $ticketType): self
    {
        return new self(
            ticketTypeId: $ticketType->id,
            ticketTypeName: $ticketType->name,
            price: '',
            discount: '',
        );
    }

    // Builds one CMS ticket-price row from the stored pricing record.
    public static function fromTicketPrice(TicketPrice $ticketPrice, string $ticketTypeName): self
    {
        return new self(
            ticketTypeId: $ticketPrice->ticketTypeId,
            ticketTypeName: $ticketTypeName,
            price: self::formatDecimal($ticketPrice->price),
            discount: self::formatDecimal($ticketPrice->discount),
        );
    }

    /**
     * @param array<string, mixed> $request
     * @param array<int, TicketType> $ticketTypesById
     */
    // Builds one CMS ticket-price row from the posted nested session form data.
    public static function fromRequest(array $request, array $ticketTypesById): self
    {
        $ticketTypeId = self::parseNullableInt($request['ticket_type_id'] ?? null);
        $ticketTypeName = $ticketTypeId !== null
            ? trim((string) ($ticketTypesById[$ticketTypeId]?->name ?? ''))
            : '';

        return new self(
            ticketTypeId: $ticketTypeId,
            ticketTypeName: $ticketTypeName,
            price: trim((string) ($request['price'] ?? '')),
            discount: trim((string) ($request['discount'] ?? '')),
        );
    }

    // Tells the CMS whether this ticket-price row is effectively empty.
    public function isEmpty(): bool
    {
        return $this->price === '' && $this->discount === '';
    }

    // Formats one stored decimal into the admin form representation.
    private static function formatDecimal(float $value): string
    {
        return number_format($value, 2, '.', '');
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
}
