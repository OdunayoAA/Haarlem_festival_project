<?php

namespace App\Models\Admin\History;

final class HistoryLandingPageState
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly HistoryLandingPageInput $input,
        public readonly string $formError = '',
    ) {}

    public function withFormError(string $formError): self
    {
        return new self($this->pageTitle, $this->slug, $this->input, $formError);
    }
}
