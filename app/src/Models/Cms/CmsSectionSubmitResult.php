<?php

namespace App\Models\Cms;

final class CmsSectionSubmitResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?CmsSectionFormState $formState = null,
        public readonly string $redirectTo = '',
        public readonly string $message = '',
    ) {}

    // Builds the successful section-submit result used by the controller redirect.
    public static function success(string $redirectTo, string $message): self
    {
        return new self(
            success: true,
            formState: null,
            redirectTo: $redirectTo,
            message: $message,
        );
    }

    // Builds the failed section-submit result used to re-render the form.
    public static function failure(CmsSectionFormState $formState): self
    {
        return new self(
            success: false,
            formState: $formState,
        );
    }
}
