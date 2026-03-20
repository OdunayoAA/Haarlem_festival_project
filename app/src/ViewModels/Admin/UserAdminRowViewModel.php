<?php

namespace App\ViewModels\Admin;

final class UserAdminRowViewModel
{
    public function __construct(
        public readonly int $id,
        public readonly string $role,
        public readonly string $name,
        public readonly string $username,
        public readonly string $email,
        public readonly string $registrationDate,
        public readonly string $verificationLabel,
        public readonly bool $isVerified,
        public readonly string $editUrl,
        public readonly string $deleteUrl,
    ) {}
}
