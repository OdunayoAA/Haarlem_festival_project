<?php

namespace App\Models\Cms;

final class ArtistFormState
{
    /**
     * @param CmsSectionFormState[] $detailBlocks
     */
    public function __construct(
        public readonly ?int $id,
        public readonly ArtistFormData $form,
        public readonly ArtistFormOptions $options,
        public readonly ArtistFormErrors $errors,
        public readonly array $detailBlocks,
    ) {}

    // Tells the controller whether the artist editor can be saved.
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
            form: $this->form,
            options: $this->options,
            errors: $this->errors->withFormError($message),
            detailBlocks: $this->detailBlocks,
        );
    }
}


