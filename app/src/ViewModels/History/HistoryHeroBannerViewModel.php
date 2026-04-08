<?php

namespace App\ViewModels\History;

use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History landing hero banner.
 *
 * Pulls copy, imagery, and the call-to-action out of the raw page section
 * payload so the partial can render the Figma layout without inline JSON
 * decoding or ad-hoc path resolution.
 */
final class HistoryHeroBannerViewModel
{
    private const ASSETS_BASE_PATH = '/assets/history/';
    private const DEFAULT_HERO_TEXT_TOP = 'THE';
    private const DEFAULT_HERO_TEXT_MIDDLE = 'History';
    private const DEFAULT_HERO_TEXT_BOTTOM = 'OF HAARLEM';
    private const DEFAULT_BUTTON_TEXT = 'Explore Historic Venues';
    private const DEFAULT_BUTTON_URL = '#locations';

    public function __construct(
        public readonly string $heroTextTop,
        public readonly string $heroTextMiddle,
        public readonly string $heroTextBottom,
        public readonly string $bgImage,
        public readonly string $sphereImage,
        public readonly string $sphereCaption,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $payload = self::decodePayload($section->content);

        return new self(
            heroTextTop:    self::textValue($payload['hero_text_top']    ?? null, self::DEFAULT_HERO_TEXT_TOP),
            heroTextMiddle: self::textValue($payload['hero_text_middle'] ?? null, self::DEFAULT_HERO_TEXT_MIDDLE),
            heroTextBottom: self::textValue($payload['hero_text_bottom'] ?? null, self::DEFAULT_HERO_TEXT_BOTTOM),
            bgImage:        self::resolveImagePath((string) ($section->imageUrl ?? '')),
            sphereImage:    self::resolveImagePath((string) ($payload['sphere_image'] ?? '')),
            sphereCaption:  trim((string) ($payload['sphere_caption'] ?? '')),
            btnText:        self::textValue($section->buttonText ?? null, self::DEFAULT_BUTTON_TEXT),
            btnUrl:         self::textValue($section->buttonUrl ?? null, self::DEFAULT_BUTTON_URL),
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
     * Returns the trimmed value or the provided fallback when empty.
     */
    private static function textValue(?string $value, string $fallback): string
    {
        $clean = trim((string) $value);

        return $clean !== '' ? $clean : $fallback;
    }

    /**
     * Resolves a stored image reference to a public URL, preferring the
     * History assets directory when the given path cannot be served as-is.
     */
    private static function resolveImagePath(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (self::isExternalUrl($trimmed)) {
            return $trimmed;
        }

        if (self::looksLikeAssetPath($trimmed)) {
            return $trimmed;
        }

        return self::preferHistoryAsset($trimmed);
    }

    /**
     * Tells whether a path already points to an absolute external URL.
     */
    private static function isExternalUrl(string $value): bool
    {
        return str_starts_with($value, 'http://')
            || str_starts_with($value, 'https://')
            || str_starts_with($value, '//')
            || str_starts_with($value, 'data:');
    }

    /**
     * Tells whether a path already lives under the History assets directory.
     */
    private static function looksLikeAssetPath(string $value): bool
    {
        return str_starts_with($value, self::ASSETS_BASE_PATH);
    }

    /**
     * Prefers a History asset when its basename matches a stored uploads path.
     */
    private static function preferHistoryAsset(string $value): string
    {
        $basename = basename($value);
        $historyCandidate = self::ASSETS_BASE_PATH . $basename;

        if (self::historyAssetExists($basename)) {
            return $historyCandidate;
        }

        return str_starts_with($value, '/') ? $value : self::ASSETS_BASE_PATH . $basename;
    }

    /**
     * Checks whether a basename exists in the History public assets directory.
     */
    private static function historyAssetExists(string $basename): bool
    {
        $publicDir = dirname(__DIR__, 3) . '/public';
        $fullPath = $publicDir . self::ASSETS_BASE_PATH . $basename;

        return is_file($fullPath);
    }
}
