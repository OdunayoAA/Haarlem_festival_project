<?php

namespace App\Models\Admin\Event;

use App\Enum\EventType;

final class AdminEventFormState
{
    public function __construct(
        public readonly ?int $id,
        public readonly EventType $eventType,
        public readonly AdminEventFormInput $input,
        public readonly AdminEventFormOptions $options,
        public readonly AdminEventFormErrors $errors,
    ) {}

    public function withFormError(string $message): self
    {
        return new self(
            id: $this->id,
            eventType: $this->eventType,
            input: $this->input,
            options: $this->options,
            errors: new AdminEventFormErrors(
                form: $message,
                title: $this->errors->title,
                description: $this->errors->description,
                heroImage: $this->errors->heroImage,
                promoVideoUrl: $this->errors->promoVideoUrl,
                promoVideoThumbnail: $this->errors->promoVideoThumbnail,
                sessions: $this->errors->sessions,
                media: $this->errors->media,
            ),
        );
    }
}
