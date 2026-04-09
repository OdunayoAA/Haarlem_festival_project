<?php

namespace App\Models\Admin\Jazz;

final class JazzLandingPageState
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly JazzLandingPageInput $input,
        public readonly string $formError = '',
    ) {}

    // Returns the same state with a new form error message. //
    public function withFormError(string $formError): self
    {
        return new self($this->pageTitle, $this->slug, $this->input, $formError);
    }
}
