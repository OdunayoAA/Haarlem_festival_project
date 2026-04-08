<?php

namespace App\ViewModels\History;

use App\ViewModels\Page\PublicPageSectionViewModel;

/**
 * View-facing contract for the History landing about section.
 *
 * Resolves the card background image, bullet, heading, and copy out of the
 * raw page section payload so the partial stays free of inline JSON decoding
 * and ad-hoc path handling.
 */
final class HistoryAboutViewModel
{
    private const ASSETS_BASE_PATH = '/assets/history/';
    private const DEFAULT_LABEL = 'About';

    public function __construct(
        public readonly string $label,
        public readonly string $heading,
        public readonly string $aboutBody,
        public readonly string $cardImage,
        public readonly string $cardBulletText,
        public readonly string $cardHeading,
    ) {}

    /**
     * Builds the view model from the shared public section wrapper.
     */
    public static function fromSection(PublicPageSectionViewModel $section): self
    {
        $payload = self::decodePayload($section->content);

        return new self(
            label:          self::textValue($section->labelText ?? null, self::DEFAULT_LABEL),
            heading:        trim((string) ($section->title ?? '')),
            aboutBody:      trim((string) ($payload['about_body'] ?? '')),
            cardImage:      self::resolveImagePath((string) ($payload['card_image'] ?? '')),
            cardBulletText: trim((string) ($payload['card_bullet_text'] ?? '')),
            cardHeading:    trim((string) ($payload['card_heading'] ?? '')),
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

        if (self::historyAssetExists($basename)) {
            return self::ASSETS_BASE_PATH . $basename;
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
