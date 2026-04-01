<?php

namespace App\Mappers\CmsMapper;

use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTicketPriceFormInput;
use App\Models\FestivalPass;
use App\Models\Session;
use App\Models\TicketPrice;

final class CmsEventSessionModelMapper
{
    // Maps one typed CMS session row into the stored shared session model.
    public function mapSession(CmsEventSessionFormInput $sessionInput, int $eventId, ?Session $existingSession): Session
    {
        $totalSeats = (int) $sessionInput->totalSeats;

        return new Session(
            id: $existingSession?->id ?? 0,
            eventId: $eventId,
            locationId: (int) $sessionInput->locationId,
            hallId: $this->nullableInt($sessionInput->hallId),
            chefId: $existingSession?->chefId,
            sessionDate: $sessionInput->sessionDate,
            startTime: $this->normalizeTime($sessionInput->startTime),
            endTime: $this->normalizeTime($sessionInput->endTime),
            language: $this->nullableString($sessionInput->language),
            totalSeats: $totalSeats,
            availableSeats: $this->availableSeats($sessionInput, $totalSeats),
            remarks: $this->nullableString($sessionInput->remarks),
            createdAt: $existingSession?->createdAt,
        );
    }

    // Maps one typed CMS ticket-price row into the stored shared ticket-price model.
    public function mapTicketPrice(int $sessionId, int $ticketTypeId, CmsEventTicketPriceFormInput $ticketPriceInput, ?TicketPrice $existingPrice): TicketPrice
    {
        return new TicketPrice(
            id: $existingPrice?->id ?? 0,
            sessionId: $sessionId,
            ticketTypeId: $ticketTypeId,
            price: (float) $ticketPriceInput->price,
            discount: $ticketPriceInput->discount !== '' ? (float) $ticketPriceInput->discount : 0.0,
            ticketType: $this->nullableString($ticketPriceInput->ticketTypeName),
        );
    }

    // Maps one typed CMS festival-pass row into the stored shared pass model.
    public function mapFestivalPass(CmsEventPassFormInput $festivalPassInput, int $eventTypeId, ?FestivalPass $existingPass): FestivalPass
    {
        return new FestivalPass(
            id: $existingPass?->id ?? 0,
            eventTypeId: $eventTypeId,
            title: $festivalPassInput->title,
            subtitle: $this->nullableString($festivalPassInput->subtitle),
            description: $this->nullableString($festivalPassInput->description),
            price: (float) $festivalPassInput->price,
            badgeText: $this->nullableString($festivalPassInput->badgeText),
            disclaimer: $this->nullableString($festivalPassInput->disclaimer),
            imageUrl: $this->nullableString($festivalPassInput->imageUrl),
            buttonText: $this->nullableString($festivalPassInput->buttonText),
            sortOrder: (int) $festivalPassInput->sortOrder,
        );
    }

    // Resolves the stored available-seats value for one submitted CMS session row.
    private function availableSeats(CmsEventSessionFormInput $sessionInput, int $totalSeats): int
    {
        return $sessionInput->availableSeats !== '' ? (int) $sessionInput->availableSeats : $totalSeats;
    }

    // Converts one empty CMS integer field into the nullable database representation.
    private function nullableInt(string $value): ?int
    {
        return trim($value) !== '' ? (int) $value : null;
    }

    // Converts one empty CMS string field into the nullable database representation.
    private function nullableString(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }

    // Normalizes one time value into the DB format expected by the shared session table.
    private function normalizeTime(string $value): string
    {
        return strlen($value) === 5 ? $value . ':00' : $value;
    }
}
