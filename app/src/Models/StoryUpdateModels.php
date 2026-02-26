<?php

namespace App\Models;

/**
 * Single-field update payload used by the quick Story CMS field form.
 */
final class StoryTextFieldUpdate
{
    public function __construct(
        /** Target section key (e.g. hero, about, detail_top). */
        public string $sectionKey,
        /** Target field key inside the section. */
        public string $fieldKey,
        /** New text value for the field. */
        public string $fieldValue,
        /** Optional display label used when upserting CMS field metadata. */
        public ?string $fieldLabel = null,
    ) {}
}

/**
 * Normalized upload payload shared by Story update DTOs.
 */
final class StoryUpload
{
    public function __construct(
        /** PHP upload error code (`UPLOAD_ERR_*`). */
        public int $error = UPLOAD_ERR_NO_FILE,
        /** Uploaded file size in bytes. */
        public int $size = 0,
        /** Temporary uploaded file path from PHP runtime. */
        public string $tmpName = '',
    ) {}
}

/**
 * One Story card row from the homepage Story cards admin form.
 */
final class StoryCardUpdate
{
    public function __construct(
        public string $title,
        public string $meta,
        public string $price,
        public string $time,
        public string $location,
        public string $href,
        public string $currentImage,
        public ?StoryUpload $uploadedImage = null,
    ) {}
}

/**
 * Batch payload for Story homepage card updates.
 */
final class StoryCardsUpdate
{
    /** @param list<StoryCardUpdate> $cards */
    public function __construct(public array $cards = []) {}
}

/**
 * Generic mapped field update used by the detail-page content form.
 */
final class StoryFieldUpdate
{
    public function __construct(
        public string $sectionKey,
        public string $fieldKey,
        public string $fieldLabel,
        public string $value,
    ) {}
}

/**
 * Detail-page content update payload:
 * mapped text fields + optional image uploads.
 */
final class StoryDetailContentUpdate
{
    /**
     * @param list<StoryFieldUpdate> $fields
     */
    public function __construct(
        public array $fields = [],
        public ?StoryUpload $detailImage = null,
        public ?StoryUpload $detailMediaLeftImage = null,
        public ?StoryUpload $detailMediaRightImage = null,
    ) {}
}

/**
 * One Story highlight card row from detail-page highlights editor.
 */
final class StoryDetailHighlightUpdate
{
    public function __construct(
        public string $title,
        public string $body,
        public string $image,
        public ?StoryUpload $uploadedImage = null,
    ) {}
}

/**
 * Batch payload for Story detail highlight cards.
 */
final class StoryDetailHighlightsUpdate
{
    /** @param list<StoryDetailHighlightUpdate> $items */
    public function __construct(public array $items = []) {}
}

/**
 * One Story gallery row from detail-page gallery editor.
 */
final class StoryDetailGalleryItemUpdate
{
    public function __construct(
        public string $image,
        public string $caption,
        public ?StoryUpload $uploadedImage = null,
    ) {}
}

/**
 * Batch payload for Story detail gallery items.
 */
final class StoryDetailGalleryUpdate
{
    /** @param list<StoryDetailGalleryItemUpdate> $items */
    public function __construct(public array $items = []) {}
}
