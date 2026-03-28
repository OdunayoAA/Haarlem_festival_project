<?php

namespace App\Models\Cms;

final class CmsArtistEditorState
{
    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    public function __construct(
        public readonly ?int $id,
        public readonly CmsArtistFormInput $input,
        public readonly CmsArtistFormOptions $options,
        public readonly CmsArtistFormErrors $errors,
        public readonly array $detailBlocks,
    ) {}

    // Tells the CMS controller whether the artist form can be saved.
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

    // Returns the same artist editor state with a top-level form error.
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