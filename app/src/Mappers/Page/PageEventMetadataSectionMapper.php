<?php

namespace App\Mappers\Page;

use App\Models\Database\Event\Event;
use App\Models\Database\Commerce\FestivalPass;
use App\Models\Public\Page\EventDescriptionSectionData;
use App\Models\Public\Page\EventMetaNamedItem;
use App\Models\Public\Page\EventMetaSectionData;
use App\Models\Public\Page\EventMetaSession;
use App\Models\Public\Page\FestivalPassesSectionData;
use App\Models\Database\Commerce\TicketPrice;

final class PageEventMetadataSectionMapper
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Builds the event meta section.
    public function buildEventMeta(
        Event $event,
        array $sessions,
        array $halls,
        array $locations,
        array $pricingBySessionId,
        ?float $minPrice,
    ): EventMetaSectionData {
        return new EventMetaSectionData(
            event: $event,
            sessions: array_map(
                fn($session): EventMetaSession => $this->mapEventMetaSession(
                    $session,
                    $halls,
                    $locations,
                    $pricingBySessionId[$session->id] ?? [],
                    $minPrice,
                ),
                $sessions,
            ),
            min_price: $minPrice,
        );
    }

    // Builds the event description section.
    public function buildEventDescription(Event $event, array $artists): EventDescriptionSectionData
    {
        return new EventDescriptionSectionData(
            event: $event,
            artists: $artists,
        );
    }

    // Builds the festival passes section.
    public function buildFestivalPasses(?Event $event, array $passes): FestivalPassesSectionData
    {
        return new FestivalPassesSectionData(
            event: $event,
            passes: array_map(
                fn(FestivalPass $pass): FestivalPass => $this->normalizedPass($pass),
                $passes,
            ),
        );
    }

    // Maps one event session into its metadata row.
    /**
     * @param TicketPrice[] $sessionPrices
     */
    private function mapEventMetaSession($session, array $halls, array $locations, array $sessionPrices, ?float $minPrice): EventMetaSession
    {
        $location = $locations[$session->locationId] ?? null;
        $hall = $session->hallId !== null ? ($halls[$session->hallId] ?? null) : null;
        $date = new \DateTimeImmutable($session->sessionDate);
        $price = $this->sessionMinPrice($sessionPrices, $minPrice);
        $locationLabel = !empty($hall?->name) ? $hall->name : ($location?->name ?? '');

        return new EventMetaSession(
            id: (int) $session->id,
            eventId: (int) $session->eventId,
            sessionDate: (string) $session->sessionDate,
            startTime: (string) $session->startTime,
            endTime: (string) $session->endTime,
            dayLabel: $date->format('l'),
            dateLabel: $date->format('d F Y'),
            startTimeLabel: substr((string) $session->startTime, 0, 5),
            endTimeLabel: substr((string) $session->endTime, 0, 5),
            language: $session->language,
            minPrice: $minPrice,
            priceLabel: $price <= 0 ? 'FREE' : 'EUR ' . number_format($price, 2),
            locationLabel: $locationLabel,
            location: $location !== null ? new EventMetaNamedItem((string) $location->name) : null,
            hall: $hall !== null ? new EventMetaNamedItem((string) $hall->name) : null,
        );
    }

    /**
     * @param TicketPrice[] $sessionPrices
     */
    private function sessionMinPrice(array $sessionPrices, ?float $fallbackMinPrice): float
    {
        if ($sessionPrices === []) {
            return (float) ($fallbackMinPrice ?? 0);
        }

        $values = array_map(
            static fn(TicketPrice $ticketPrice): float => $ticketPrice->finalPrice(),
            $sessionPrices,
        );

        return (float) min($values);
    }

    // Keeps the public festival-pass image path ready for the frontend.
    private function normalizedPass(FestivalPass $pass): FestivalPass
    {
        return new FestivalPass(
            id: $pass->id,
            eventTypeId: $pass->eventTypeId,
            title: $pass->title,
            subtitle: $pass->subtitle,
            description: $pass->description,
            price: $pass->price,
            badgeText: $pass->badgeText,
            disclaimer: $pass->disclaimer,
            imageUrl: $this->assetPathMapper->normalizeStoredImagePath($pass->imageUrl ?? ''),
            buttonText: $pass->buttonText,
            sortOrder: $pass->sortOrder,
        );
    }
}