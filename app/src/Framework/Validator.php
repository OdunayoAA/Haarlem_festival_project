<?php

namespace App\Framework;

use App\Enum\UserRole;
use App\Exceptions\UserFacingException;

final class Validator
{
    /** Admin create user using the userEdit validation and requiring a password. */
    public static function userCreate(array $p): array
    {
        [$role, $name, $username, $email] = self::userEdit($p);

        $pass = trim((string)($p['password'] ?? ''));
        if (strlen($pass) < 8) throw new UserFacingException('Password must be at least 8 characters');

        return [$role, $name, $username, $email, $pass];
    }

    /** Validates the shared admin edit-user input. */
    public static function userEdit(array $p): array
    {
        $role = trim((string)($p['role'] ?? ''));
        $name = trim((string)($p['name'] ?? ''));
        $username = self::username((string)($p['username'] ?? ''));
        $email = trim((string)($p['email'] ?? ''));

        if (!UserRole::tryFrom($role)) throw new UserFacingException('Invalid role');
        if ($name === '') throw new UserFacingException('Name is required');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new UserFacingException('Invalid email');

        return [$role, $name, $username, strtolower($email)];
    }

    /** Validates a username so auth and admin flows use the same rule set. */
    public static function username(string $value): string
    {
        $username = strtolower(trim($value));

        if ($username === '') throw new UserFacingException('Username is required');
        if (!preg_match('/^[a-z0-9._-]{3,120}$/', $username)) {
            throw new UserFacingException('Username must be 3+ characters and use only letters, numbers, dots, underscores, or hyphens');
        }

        return $username;
    }

    /** Password + confirm validation (used by reset/change password flows) */
    public static function passwordConfirm(string $pass, string $confirm): string
    {
        $p = trim($pass);
        $c = trim($confirm);

        if ($p === '' || $c === '') throw new UserFacingException('All fields are required');
        if ($p !== $c) throw new UserFacingException('Passwords do not match');
        if (strlen($p) < 8) throw new UserFacingException('Password must be at least 8 characters');

        return $p;
    }
}
