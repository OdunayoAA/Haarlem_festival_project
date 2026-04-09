<?php

namespace App\Models\Admin\Dance;

final class DanceArtistPageState
{
    public function __construct(
        public readonly string $pageTitle,
        public readonly string $slug,
        public readonly DanceArtistPageInput $input,
        public readonly string $formError = '',
    ) {}

    public function withFormError(string $formError): self
    {
        return new self($this->pageTitle, $this->slug, $this->input, $formError);
    }
}
