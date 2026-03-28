<?php

namespace App\Models\Cms;

final class CmsEventFormErrors
{
    /**
     * @param array<string, string> $sessions
     * @param array<string, string> $passes
     * @param array<string, string> $mediaSlots
     */
    public function __construct(
        public readonly string $form = '',
        public readonly string $eventTypeId = '',
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly string $heroImage = '',
        public readonly string $promoVideoUrl = '',
        public readonly string $promoVideoThumbnail = '',
        public readonly array $sessions = [],
        public readonly array $passes = [],
        public readonly array $mediaSlots = [],
    ) {}

    // Tells the controller whether the event form has any validation problems to show.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->eventTypeId !== ''
            || $this->title !== ''
            || $this->description !== ''
            || $this->heroImage !== ''
            || $this->promoVideoUrl !== ''
            || $this->promoVideoThumbnail !== ''
            || $this->sessions !== []
            || $this->passes !== []
            || $this->mediaSlots !== [];
    }

    // Returns the first validation message that should be shown as the save failure.
    public function firstMessage(): string
    {
        foreach ([
            $this->form,
            $this->eventTypeId,
            $this->title,
            $this->description,
            $this->heroImage,
            $this->promoVideoUrl,
            $this->promoVideoThumbnail,
        ] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        foreach ([$this->sessions, $this->passes, $this->mediaSlots] as $nestedErrors) {
            foreach ($nestedErrors as $message) {
                if ($message !== '') {
                    return $message;
                }
            }
        }

        return 'The event could not be saved.';
    }
    // Builds an empty typed error bag for the CMS event form.
    public static function empty(): self
    {
        return new self();
    }

    // Returns the same event error bag with a new top-level form message.
    public function withFormError(string $message): self
    {
        return new self(
            form: $message,
            eventTypeId: $this->eventTypeId,
            title: $this->title,
            description: $this->description,
            heroImage: $this->heroImage,
            promoVideoUrl: $this->promoVideoUrl,
            promoVideoThumbnail: $this->promoVideoThumbnail,
            sessions: $this->sessions,
            passes: $this->passes,
            mediaSlots: $this->mediaSlots,
        );
    }

    // Returns one nested CMS session error message by its dotted field path.
    public function sessionError(string $path): string
    {
        return trim((string) ($this->sessions[$path] ?? ''));
    }

    // Returns one nested CMS pass error message by its dotted field path.
    public function passError(string $path): string
    {
        return trim((string) ($this->passes[$path] ?? ''));
    }

    // Returns one event media-slot validation message by its shared image type.
    public function mediaSlotError(string $imageType): string
    {
        return trim((string) ($this->mediaSlots[$imageType] ?? ''));
    }
}
