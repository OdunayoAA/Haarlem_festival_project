<?php

namespace App\Models\Cms;

use App\Models\Page;

final class CmsPageEditorState
{
    /**
     * @param CmsSectionFormState[] $blocks
     */
    public function __construct(
        public readonly Page $page,
        public readonly array $blocks,
        public readonly string $formError = '',
    ) {}

    // Tells the CMS controller whether the page editor has block errors.
    public function hasErrors(): bool
    {
        foreach ($this->blocks as $block) {
            if ($block->errors->hasAny()) {
                return true;
            }
        }

        return false;
    }

    // Returns the same page editor state with a top-level form error.
    public function withFormError(string $message): self
    {
        return new self(
            page: $this->page,
            blocks: $this->blocks,
            formError: $message,
        );
    }
}