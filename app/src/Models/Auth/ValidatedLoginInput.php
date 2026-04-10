<?php

namespace App\Models\Auth;

final class ValidatedLoginInput
{
    // This method creates the validated login input model. //
    public function __construct(
        public readonly string $identifier,
        public readonly string $password,
    ) {}
}
