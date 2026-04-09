<?php

namespace App\Models\AdminContent;

use App\Models\Page;

final class EditablePageState
{
    /**
     * @param EditableSectionInput[] $sections
     */
    public function __construct(
        public readonly Page $page,
        public readonly array $sections,
        public readonly string $formError = '',
    ) {}

    // Returns one copy of the page state with a form-level error. //
    public function withFormError(string $message): self
    {
        return new self($this->page, $this->sections, $message);
    }
}
