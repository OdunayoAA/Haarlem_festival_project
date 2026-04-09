<?php

namespace App\Models\Admin\Story;

final class StoryLandingPageState
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly StoryLandingPageInput $input,
        public readonly string $formError = '',
    ) {}

    // Returns the same state with a new form error message. //
    public function withFormError(string $formError): self
    {
        return new self($this->pageTitle, $this->slug, $this->input, $formError);
    }
}
