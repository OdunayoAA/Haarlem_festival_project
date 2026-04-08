<?php

namespace App\Models\Cms;

use App\Models\Page;

final class CmsPageEditorState
{
    /**
     * @param CmsSectionFormState[] $blocks
     * @param CmsEventPassFormInput[] $festivalPasses
     * @param array<string, string> $festivalPassErrors
     */
    public function __construct(
        public readonly Page $page,
        public readonly array $blocks,
        public readonly string $formError = '',
        public readonly array $festivalPasses = [],
        public readonly array $festivalPassErrors = [],
    ) {}

    // Tells the CMS controller whether the page editor has block or pass errors. //
    public function hasErrors(): bool
    {
        foreach ($this->blocks as $block) {
            if ($block->errors->hasAny()) {
                return true;
            }
        }

        return $this->festivalPassErrors !== [];
    }

    // Tells the page editor whether this page owns shared festival-pass records. //
    public function showsFestivalPassEditor(): bool
    {
        return in_array($this->page->pageDefinitionCode, ['landing-dance', 'landing-jazz'], true);
    }

    // Returns the same page editor state with a top-level form error. //
    public function withFormError(string $message): self
    {
        return new self(
            page: $this->page,
            blocks: $this->blocks,
            formError: $message,
            festivalPasses: $this->festivalPasses,
            festivalPassErrors: $this->festivalPassErrors,
        );
    }
}
