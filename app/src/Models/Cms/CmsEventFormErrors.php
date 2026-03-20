<?php

namespace App\Models\Cms;

final class CmsEventFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $eventTypeId = '',
        public readonly string $title = '',
        public readonly string $heroImage = '',
        public readonly string $promoVideoUrl = '',
        public readonly string $promoVideoThumbnail = '',
    ) {}

    // Tells the controller whether the event form has any validation problems to show.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->eventTypeId !== ''
            || $this->title !== ''
            || $this->heroImage !== ''
            || $this->promoVideoUrl !== ''
            || $this->promoVideoThumbnail !== '';
    }

    // Returns the first validation message that should be shown as the save failure.
    public function firstMessage(): string
    {
        foreach ([
            $this->form,
            $this->eventTypeId,
            $this->title,
            $this->heroImage,
            $this->promoVideoUrl,
            $this->promoVideoThumbnail,
        ] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        return 'The event could not be saved.';
    }

    // Builds an empty typed error bag for the CMS event form.
    public static function empty(): self
    {
        return new self();
    }
}
