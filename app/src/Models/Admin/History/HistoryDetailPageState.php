<?php

namespace App\Models\Admin\History;

final class HistoryDetailPageState
{
    public function __construct(
        public readonly int $eventId,
        public readonly string $eventTitle,
        public readonly string $slug,
        public readonly HistoryDetailPageInput $input,
        public readonly string $formError = '',
    ) {}

    // Returns the same History state with a new form error. //
    public function withFormError(string $formError): self
    {
        return new self($this->eventId, $this->eventTitle, $this->slug, $this->input, $formError);
    }
}
