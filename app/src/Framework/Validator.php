<?php

namespace App\Framework;

use App\Enum\UserRole;

final class Validator
{
    /** Admin create user using the userEdit for the validation (password required) */
    public static function userCreate(array $p): array
    {
        [$role, $name, $email] = self::userEdit($p);

        $pass = trim((string)($p['password'] ?? ''));
        if (strlen($pass) < 8) throw new \Exception("Password must be at least 8 characters");

        return [$role, $name, $email, $pass];
    }

    /** Validate Admin edit user */
    public static function userEdit(array $p): array
    {
        $role  = trim((string)($p['role'] ?? ''));
        $name  = trim((string)($p['name'] ?? ''));
        $email = trim((string)($p['email'] ?? ''));

        if (!UserRole::tryFrom($role)) throw new \Exception("Invalid role");
        if ($name === '') throw new \Exception("Name is required");
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new \Exception("Invalid email");

        return [$role, $name, $email];
    }

    /** Password + confirm validation (used by reset/change password flows) */
    public static function passwordConfirm(string $pass, string $confirm): string
    {
        $p = trim($pass);
        $c = trim($confirm);

        if ($p === '' || $c === '') throw new \Exception("All fields are required");
        if ($p !== $c) throw new \Exception("Passwords do not match");
        if (strlen($p) < 8) throw new \Exception("Password must be at least 8 characters");

        return $p;
    }
}
