<?php

namespace App\Models\Auth;

final class ValidatedRegistrationInput
{
    // This method creates the validated registration input model. //
    public function __construct(
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly string $password,
        public readonly string $phone,
        public readonly string $address,
    ) {}
}
