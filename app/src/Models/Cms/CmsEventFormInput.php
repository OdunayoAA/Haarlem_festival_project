<?php

namespace App\Models\Cms;

use App\Models\Event;
use App\Models\TicketType;

final class CmsEventFormInput
{
    /**
     * @param CmsEventSessionFormInput[] $sessions
     * @param CmsEventPassFormInput[] $passes
     * @param CmsEventMediaSlotInput[] $mediaSlots
     */
    public function __construct(
        public readonly ?int $eventTypeId = null,
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly string $heroImage = '',
        public readonly string $promoVideoUrl = '',
        public readonly string $promoVideoThumbnail = '',
        public readonly array $sessions = [],
        public readonly array $passes = [],
        public readonly array $mediaSlots = [],
        public readonly CmsUploadedFile $heroImageUpload = new CmsUploadedFile(),
        public readonly CmsUploadedFile $promoVideoUpload = new CmsUploadedFile(),
        public readonly CmsUploadedFile $promoVideoThumbnailUpload = new CmsUploadedFile(),
    ) {}

    /**
     * @param TicketType[] $ticketTypes
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     */
    // Creates an empty event form input for the admin create screen.
    public static function empty(array $ticketTypes = [], ?int $eventTypeId = null, array $mediaSlotDefinitions = []): self
    {
        return new self(
            eventTypeId: $eventTypeId,
            sessions: $ticketTypes !== [] ? [CmsEventSessionFormInput::empty($ticketTypes)] : [],
            mediaSlots: self::emptyMediaSlots($mediaSlotDefinitions),
        );
    }

    /**
     * @param array<int, TicketType> $ticketTypesById
     * @param TicketType[] $ticketTypes
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     */
    // Builds typed event form input from the admin request body and uploaded files.
    public static function fromRequest(array $request, array $files = [], array $ticketTypesById = [], array $ticketTypes = [], array $mediaSlotDefinitions = []): self
    {
        return new self(
            eventTypeId: self::parseNullableInt($request['event_type_id'] ?? null),
            title: trim((string) ($request['title'] ?? '')),
            description: trim((string) ($request['description'] ?? '')),
            heroImage: trim((string) ($request['current_card_image'] ?? $request['current_hero_image'] ?? '')),
            promoVideoUrl: trim((string) ($request['current_promo_video_url'] ?? '')),
            promoVideoThumbnail: trim((string) ($request['current_promo_video_thumbnail'] ?? '')),
            sessions: self::parseSessions($request['sessions'] ?? [], $ticketTypesById, $ticketTypes),
            passes: self::parsePasses($request['passes'] ?? [], $files['passes'] ?? null),
            mediaSlots: self::parseMediaSlots($request['media_slot_current'] ?? [], $files['media_slot_upload'] ?? null, $mediaSlotDefinitions),
            heroImageUpload: CmsUploadedFile::fromArray($files['card_image_upload'] ?? $files['hero_image_upload'] ?? null),
            promoVideoUpload: CmsUploadedFile::fromArray($files['promo_video_upload'] ?? null),
            promoVideoThumbnailUpload: CmsUploadedFile::fromArray($files['promo_video_thumbnail_upload'] ?? null),
        );
    }

    // Builds typed event form input from the stored event model when editing.
    public static function fromEvent(Event $event): self
    {
        return new self(
            eventTypeId: $event->event_type_id,
            title: $event->title,
            description: trim((string) ($event->description ?? '')),
            heroImage: trim((string) ($event->hero_image ?? '')),
            promoVideoUrl: trim((string) ($event->promo_video_url ?? '')),
            promoVideoThumbnail: trim((string) ($event->promo_video_thumbnail ?? '')),
        );
    }

    // Builds the shared slug preview from the current event title.
    public function derivedSlug(): string
    {
        $slug = strtolower($this->title);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug) ?? '';
        return trim($slug, '-');
    }

    // Parses a nullable integer value from the event form.
    private static function parseNullableInt(mixed $value): ?int
    {
        $stringValue = trim((string) $value);

        if ($stringValue === '' || !ctype_digit($stringValue)) {
            return null;
        }

        return (int) $stringValue;
    }

    /**
     * @param mixed $sessions
     * @param array<int, TicketType> $ticketTypesById
     * @param TicketType[] $ticketTypes
     * @return CmsEventSessionFormInput[]
     */
    // Parses the posted nested CMS session rows into typed form input models.
    private static function parseSessions(mixed $sessions, array $ticketTypesById, array $ticketTypes): array
    {
        if (!is_array($sessions)) {
            return [];
        }

        $items = [];

        foreach ($sessions as $sessionRequest) {
            if (!is_array($sessionRequest)) {
                continue;
            }

            $items[] = CmsEventSessionFormInput::fromRequest($sessionRequest, $ticketTypesById, $ticketTypes);
        }

        return $items;
    }

    /**
     * @param mixed $passes
     * @return CmsEventPassFormInput[]
     */
    // Parses the posted nested CMS festival-pass rows into typed form input models.
    private static function parsePasses(mixed $passes, mixed $uploads): array
    {
        if (!is_array($passes)) {
            return [];
        }

        $items = [];

        foreach ($passes as $passIndex => $passRequest) {
            if (!is_array($passRequest)) {
                continue;
            }

            $items[] = CmsEventPassFormInput::fromRequest(
                $passRequest,
                self::nestedPassUpload($uploads, (string) $passIndex),
            );
        }

        return $items;
    }

    /**
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return CmsEventMediaSlotInput[]
     */
    // Builds one empty media-slot list for the selected event template.
    private static function emptyMediaSlots(array $mediaSlotDefinitions): array
    {
        $slots = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $slots[] = CmsEventMediaSlotInput::empty($definition->imageType);
        }

        return $slots;
    }

    /**
     * @param mixed $currentValues
     * @param mixed $uploads
     * @param CmsEventMediaSlotDefinition[] $mediaSlotDefinitions
     * @return CmsEventMediaSlotInput[]
     */
    // Parses the template-specific event media slots posted from the CMS form.
    private static function parseMediaSlots(mixed $currentValues, mixed $uploads, array $mediaSlotDefinitions): array
    {
        $storedValues = is_array($currentValues) ? $currentValues : [];
        $slots = [];

        foreach ($mediaSlotDefinitions as $definition) {
            $imageType = $definition->imageType;

            $slots[] = new CmsEventMediaSlotInput(
                imageType: $imageType,
                currentValue: trim((string) ($storedValues[$imageType] ?? '')),
                upload: self::nestedUpload($uploads, $imageType),
            );
        }

        return $slots;
    }

    // Extracts one nested uploaded file from the event media-slot upload group.
    private static function nestedUpload(mixed $uploads, string $imageType): CmsUploadedFile
    {
        if (!is_array($uploads)) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $uploads['name'][$imageType] ?? '',
            'type' => $uploads['type'][$imageType] ?? '',
            'tmp_name' => $uploads['tmp_name'][$imageType] ?? '',
            'error' => $uploads['error'][$imageType] ?? UPLOAD_ERR_NO_FILE,
            'size' => $uploads['size'][$imageType] ?? 0,
        ]);
    }

    // Extracts one uploaded pass image from the nested event pass payload.
    private static function nestedPassUpload(mixed $uploads, string $index): CmsUploadedFile
    {
        if (!is_array($uploads)) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $uploads['name'][$index]['image_upload'] ?? '',
            'type' => $uploads['type'][$index]['image_upload'] ?? '',
            'tmp_name' => $uploads['tmp_name'][$index]['image_upload'] ?? '',
            'error' => $uploads['error'][$index]['image_upload'] ?? UPLOAD_ERR_NO_FILE,
            'size' => $uploads['size'][$index]['image_upload'] ?? 0,
        ]);
    }
}
