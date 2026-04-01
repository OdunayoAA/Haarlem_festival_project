<?php

namespace App\Models\Cms;

final class ArtistFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $image = '',
    ) {}

    // Tells the controller whether the artist form has any validation problems.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->name !== ''
            || $this->type !== ''
            || $this->image !== '';
    }

    // Returns the first validation message that should be shown.
    public function firstMessage(): string
    {
        foreach ([$this->form, $this->name, $this->type, $this->image] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        return 'The artist could not be saved.';
    }

    // Builds an empty error bag for the artist form.
    public static function empty(): self
    {
        return new self();
    }

    // Returns the same error bag with a top-level form message.
    public function withFormError(string $message): self
    {
        return new self(
            form: $message,
            name: $this->name,
            type: $this->type,
            image: $this->image,
        );
    }
}
