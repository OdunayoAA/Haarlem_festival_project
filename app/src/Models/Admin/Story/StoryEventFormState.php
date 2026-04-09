<?php

namespace App\Models\Admin\Story;

final class StoryEventFormState
{
    public function __construct(
        public readonly ?int $id,
        public readonly StoryEventFormInput $input,
        public readonly StoryEventFormOptions $options,
        public readonly StoryEventFormErrors $errors,
    ) {}

    public function withFormError(string $message): self
    {
        return new self(
            id: $this->id,
            input: $this->input,
            options: $this->options,
            errors: new StoryEventFormErrors($message, $this->errors->title, $this->errors->description, $this->errors->heroImage, $this->errors->sessions),
        );
    }
}
