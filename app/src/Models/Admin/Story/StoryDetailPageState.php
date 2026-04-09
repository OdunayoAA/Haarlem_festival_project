<?php

namespace App\Models\Admin\Story;

final class StoryDetailPageState
{
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $slug,
        public readonly StoryDetailPageInput $input,
        public readonly string $formError = '',
    ) {}

    // Returns the same state with a new form error message. //
    public function withFormError(string $formError): self
    {
        return new self($this->eventId, $this->eventTitle, $this->slug, $this->input, $formError);
    }
}
