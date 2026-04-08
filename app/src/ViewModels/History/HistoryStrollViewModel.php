<?php

namespace App\ViewModels\History;

use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History landing stroll intro section.
 *
 * Wraps the section heading and subtitle so the partial stays free of inline
 * JSON decoding and ad-hoc fallbacks.
 */
final class HistoryStrollViewModel
{
    private const DEFAULT_HEADING = 'A Stroll through History';

    public function __construct(
        public readonly string $heading,
        public readonly string $subtitle,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $payload = self::decodePayload($section->content);

        return new self(
            heading: self::resolveHeading($section->title),
            subtitle: trim((string) ($payload['subtitle'] ?? '')),
        );
    }

    /**
     * Decodes a JSON section payload into an associative array.
     *
     * @return array<string, mixed>
     */
    private static function decodePayload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);

        return is_array($decoded) ? $decoded : [];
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
