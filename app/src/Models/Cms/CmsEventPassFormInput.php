<?php

namespace App\Models\Cms;

use App\Models\FestivalPass;

final class CmsEventPassFormInput
{
    public function __construct(
        public readonly ?int $id = null,
        public readonly string $title = '',
        public readonly string $subtitle = '',
        public readonly string $description = '',
        public readonly string $price = '',
        public readonly string $badgeText = '',
        public readonly string $disclaimer = '',
        public readonly string $imageUrl = '',
        public readonly string $buttonText = '',
        public readonly string $buttonUrl = '',
        public readonly string $sortOrder = '0',
        public readonly CmsUploadedFile $imageUpload = new CmsUploadedFile(),
    ) {}

    // Builds one empty CMS festival-pass row for the shared event-type editor.
    public static function empty(): self
    {
        return new self();
    }

    // Builds one CMS festival-pass row from the stored shared pass record.
    public static function fromFestivalPass(FestivalPass $festivalPass): self
    {
        return new self(
            id: $festivalPass->id,
            title: $festivalPass->title,
            subtitle: trim((string) ($festivalPass->subtitle ?? '')),
            description: trim((string) ($festivalPass->description ?? '')),
            price: number_format($festivalPass->price, 2, '.', ''),
            badgeText: trim((string) ($festivalPass->badgeText ?? '')),
            disclaimer: trim((string) ($festivalPass->disclaimer ?? '')),
            imageUrl: trim((string) ($festivalPass->imageUrl ?? '')),
            buttonText: trim((string) ($festivalPass->buttonText ?? '')),
            buttonUrl: trim((string) ($festivalPass->buttonUrl ?? '')),
            sortOrder: (string) $festivalPass->sortOrder,
        );
    }

    /**
     * @param array<string, mixed> $request
     */
    // Builds one CMS festival-pass row from the posted nested event form payload.
    public static function fromRequest(array $request, ?CmsUploadedFile $imageUpload = null): self
    {
        return new self(
            id: self::parseNullableInt($request['id'] ?? null),
            title: trim((string) ($request['title'] ?? '')),
            subtitle: trim((string) ($request['subtitle'] ?? '')),
            description: trim((string) ($request['description'] ?? '')),
            price: trim((string) ($request['price'] ?? '')),
            badgeText: trim((string) ($request['badge_text'] ?? '')),
            disclaimer: trim((string) ($request['disclaimer'] ?? '')),
            imageUrl: trim((string) ($request['current_image_url'] ?? $request['image_url'] ?? '')),
            buttonText: trim((string) ($request['button_text'] ?? '')),
            buttonUrl: trim((string) ($request['button_url'] ?? '')),
            sortOrder: trim((string) ($request['sort_order'] ?? '0')),
            imageUpload: $imageUpload ?? new CmsUploadedFile(),
        );
    }

    // Builds one updated pass input after the media mapper resolves the stored image path.
    public function withImageUrl(string $imageUrl): self
    {
        return new self(
            id: $this->id,
            title: $this->title,
            subtitle: $this->subtitle,
            description: $this->description,
            price: $this->price,
            badgeText: $this->badgeText,
            disclaimer: $this->disclaimer,
            imageUrl: $imageUrl,
            buttonText: $this->buttonText,
            buttonUrl: $this->buttonUrl,
            sortOrder: $this->sortOrder,
            imageUpload: $this->imageUpload,
        );
    }

    // Tells the CMS whether this festival-pass row is effectively empty.
    public function isEmpty(): bool
    {
        return $this->title === ''
            && $this->subtitle === ''
            && $this->description === ''
            && $this->price === ''
            && $this->badgeText === ''
            && $this->disclaimer === ''
            && $this->imageUrl === ''
            && $this->buttonText === ''
            && $this->buttonUrl === '';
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
