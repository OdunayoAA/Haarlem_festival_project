<?php

namespace App\Models\Cms;

final class CmsEventEditorState
{
    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    public function __construct(
        public readonly ?int $id,
        public readonly CmsEventFormInput $input,
        public readonly CmsEventFormOptions $options,
        public readonly CmsEventFormErrors $errors,
        public readonly array $detailBlocks,
    ) {}

    // Tells the CMS controller whether the event form can be saved.
    public function hasErrors(): bool
    {
        if ($this->errors->hasAny()) {
            return true;
        }

        foreach ($this->detailBlocks as $detailBlock) {
            if ($detailBlock->errors->hasAny()) {
                return true;
            }
        }

        return false;
    }

    // Returns the same event editor state with a top-level form error.
    public function withFormError(string $message): self
    {
        return new self(
            id: $this->id,
            input: $this->input,
            options: $this->options,
            errors: $this->errors->withFormError($message),
            detailBlocks: $this->detailBlocks,
        );
    }
}