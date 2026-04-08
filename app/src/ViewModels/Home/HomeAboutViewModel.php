<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel for the homepage about / stats section.
 */
final class HomeAboutViewModel
{
    public function __construct(
        public readonly string $primaryImage,
        public readonly string $secondaryImage,
        public readonly string $daysLabel,
        public readonly string $eventsLabel,
        public readonly string $venuesLabel,
        public readonly string $dayCount,
        public readonly string $eventTypeCount,
        public readonly string $venueCountDisplay,
        public readonly string $bodyHtml,
        public readonly string $title,
        public readonly string $labelText,
        public readonly string $accentWord,
    ) {}

    /**
     * Builds the about ViewModel from one CMS page section.
     * Expects dayCount, eventTypeCount and venueCount to have been enriched on the section.
     */
    public static function fromSection(PageSection $section): self
    {
        $payload    = self::decodePayload($section->content);
        $mapper     = new CmsSectionUploadMapper();
        $venueCount = (int) ($section->venueCount ?? 0);

        return new self(
            primaryImage:      $mapper->resolvePublicImagePath((string) ($section->image_url ?? '')),
            secondaryImage:    $mapper->resolvePublicImagePath(self::text($payload, 'secondaryImage')),
            daysLabel:         self::text($payload, 'statsDaysLabel'),
            eventsLabel:       self::text($payload, 'statsEventsLabel'),
            venuesLabel:       self::text($payload, 'statsVenuesLabel'),
            dayCount:          (string) ($section->dayCount ?? 0),
            eventTypeCount:    (string) ($section->eventTypeCount ?? 0),
            venueCountDisplay: $venueCount >= 20 ? '20+' : (string) $venueCount,
            bodyHtml:          self::text($payload, 'body'),
            title:             trim((string) ($section->title ?? '')),
            labelText:         trim((string) ($section->label_text ?? '')),
            accentWord:        trim((string) ($section->subtitle ?? '')),
        );
    }

    private static function decodePayload(?string $content): array
    {
        $text = trim((string) $content);
        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }
        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function text(array $payload, string $key): string
    {
        return is_string($payload[$key] ?? null) ? trim((string) $payload[$key]) : '';
    }
}
