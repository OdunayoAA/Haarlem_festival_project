<?php

namespace App\Models\Cms;

use App\Models\Artist;

final class CmsArtistFormInput
{
    /**
     * @param int[] $sessionIds
     */
    public function __construct(
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $shortDescription = '',
        public readonly string $imageUrl = '',
        public readonly array $sessionIds = [],
        public readonly CmsUploadedFile $imageUpload = new CmsUploadedFile(),
    ) {}

    // Creates an empty artist form input for the admin create screen.
    public static function empty(): self
    {
        return new self();
    }

    // Builds typed artist form input from the admin request and uploaded files.
    public static function fromRequest(array $request, array $files = []): self
    {
        return new self(
            name: trim((string) ($request['name'] ?? '')),
            type: trim((string) ($request['type'] ?? '')),
            shortDescription: trim((string) ($request['short_description'] ?? '')),
            imageUrl: trim((string) ($request['current_image_url'] ?? '')),
            sessionIds: self::parseIntList($request['session_ids'] ?? []),
            imageUpload: CmsUploadedFile::fromArray($files['image_upload'] ?? null),
        );
    }

    /**
     * @param int[] $sessionIds
     */
    // Builds typed artist form input from the stored artist model when editing.
    public static function fromArtist(Artist $artist, array $sessionIds = []): self
    {
        return new self(
            name: $artist->name,
            type: trim((string) ($artist->type ?? '')),
            shortDescription: trim((string) ($artist->shortDescription ?? '')),
            imageUrl: trim((string) ($artist->imageUrl ?? '')),
            sessionIds: self::parseIntList($sessionIds),
        );
    }

    // Builds the shared slug preview from the current artist name.
    public function derivedSlug(): string
    {
        $slug = strtolower($this->name);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-');
    }

    /**
     * @return int[]
     */
    // Parses an integer id list from the artist form checkboxes.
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