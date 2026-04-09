<?php

namespace App\Models\Admin\Artist;

final class AdminArtistFormState
{
    /**
     * @param string[] $artistTypes
     */
    public function __construct(
        public readonly ?int $id,
        public readonly AdminArtistFormInput $input,
        public readonly AdminArtistFormErrors $errors,
        public readonly array $artistTypes,
    ) {}

    public function withFormError(string $message): self
    {
        return new self(
            id: $this->id,
            input: $this->input,
            errors: new AdminArtistFormErrors($message, $this->errors->name, $this->errors->type, $this->errors->image),
            artistTypes: $this->artistTypes,
        );
    }
}
