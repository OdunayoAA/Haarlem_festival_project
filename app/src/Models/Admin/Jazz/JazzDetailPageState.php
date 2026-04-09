<?php

namespace App\Models\Admin\Jazz;

final class JazzDetailPageState
{
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $slug,
        public readonly JazzDetailPageInput $input,
        public readonly string $formError = '',
    ) {}

    // Returns the same Jazz state with a new form error. //
    public function withFormError(string $formError): self
    {
        return new self($this->eventId, $this->eventTitle, $this->slug, $this->input, $formError);
    }
}
