<?php

namespace App\Models\Cms;

final class CmsArtistFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $name = '',
        public readonly string $type = '',
        public readonly string $image = '',
    ) {}

    // Tells the controller whether the artist form has any validation problems to show.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->name !== ''
            || $this->type !== ''
            || $this->image !== '';
    }

    // Returns the first validation message that should be shown as the save failure.
    public function firstMessage(): string
    {
        foreach ([$this->form, $this->name, $this->type, $this->image] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        return 'The artist could not be saved.';
    }
    // Builds an empty typed error bag for the CMS artist form.
    public static function empty(): self
    {
        return new self();
    }

    // Returns the same artist error bag with a new top-level form message.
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