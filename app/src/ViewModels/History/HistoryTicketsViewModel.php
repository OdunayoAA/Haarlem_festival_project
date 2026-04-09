<?php

namespace App\ViewModels\History;

use App\Framework\Csrf;
use App\Models\Public\Page\HistoryTicketCard;
use App\Models\Public\Page\HistoryTicketsSectionData;
use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History tickets section.
 *
 * Wraps the typed section data model with view-only concerns (heading copy,
 * asset base path, CSRF token) so the section partial stays free of inline
 * decoding and framework lookups.
 */
final class HistoryTicketsViewModel
{
    private const ASSETS_BASE_PATH = '/assets/history/';
    private const DEFAULT_HEADING = 'Tickets & Pricing';

    /**
     * @param HistoryTicketCard[]   $tickets
     * @param string[]              $days
     * @param string[]              $times
     * @param string[]              $languages
     * @param array<string, int>    $ticketPriceLookup
     * @param array<string, string> $dayDateMap
     */
    public function __construct(
        public readonly string $heading,
        public readonly string $intro,
        public readonly array  $tickets,
        public readonly array  $days,
        public readonly array  $times,
        public readonly array  $languages,
        public readonly int    $maxSpots,
        public readonly int    $eventId,
        public readonly string $basePath,
        public readonly array  $ticketPriceLookup,
        public readonly array  $dayDateMap,
        public readonly string $csrfToken,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $data = self::resolveData($section->data);
        $heading = self::resolveHeading($section->title);

        return new self(
            heading: $heading,
            intro: $data->intro,
            tickets: $data->ticketCards,
            days: $data->days,
            times: $data->times,
            languages: $data->languages,
            maxSpots: $data->maxSpots,
            eventId: $data->eventId,
            basePath: self::ASSETS_BASE_PATH,
            ticketPriceLookup: $data->ticketPriceLookup,
            dayDateMap: $data->dayDateMap,
            csrfToken: Csrf::token(),
        );
    }

    /**
     * Returns the ticket image URL, respecting already-prefixed asset paths.
     */
    public function ticketImageUrl(HistoryTicketCard $ticket): string
    {
        $image = trim($ticket->image);

        if ($image === '') {
            return '';
        }

        if (str_starts_with($image, '/') || str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        return $this->basePath . $image;
    }

    /**
     * Returns an empty data model when the section has not been enriched yet.
     */
    private static function resolveData(mixed $rawData): HistoryTicketsSectionData
    {
        if ($rawData instanceof HistoryTicketsSectionData) {
            return $rawData;
        }

        return new HistoryTicketsSectionData(
            eventId: 0,
            intro: '',
            ticketCards: [],
            sessions: [],
            days: [],
            times: [],
            languages: [],
            maxSpots: 0,
            ticketPriceLookup: [],
            dayDateMap: [],
        );
    }

    /**
     * Falls back to the default heading when the CMS title is empty.
     */
    private static function resolveHeading(?string $title): string
    {
        $clean = trim((string) $title);

        return $clean !== '' ? $clean : self::DEFAULT_HEADING;
    }
}
