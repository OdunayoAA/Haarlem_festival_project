<?php

namespace App\Models\Admin\User;

final class UserAdminFilterCatalog
{
    /**
     * @param string[] $roles
     * @param string[] $verificationOptions
     */
    public function __construct(
        public readonly array $roles,
        public readonly array $verificationOptions,
    ) {}
}
