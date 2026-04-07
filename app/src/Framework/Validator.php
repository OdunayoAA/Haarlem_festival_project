<?php

namespace App\Framework;

use App\Enum\UserRole;
use App\Exceptions\ValidationException;
use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\ValidatedLoginInput;
use App\Models\Auth\ValidatedRegistrationInput;
use App\Models\Auth\ValidatedResetPasswordInput;

final class Validator
{
    // Validates one admin create-user request and requires a password. //
    public static function userCreate(array $p): array
    {
        [$role, $name, $username, $email] = self::userEdit($p);
        $pass = self::strongPassword((string) ($p['password'] ?? ''));

        return [$role, $name, $username, $email, $pass];
    }

    // Validates one shared admin edit-user payload. //
    public static function userEdit(array $p): array
    {
        $role = trim((string)($p['role'] ?? ''));
        $name = trim((string)($p['name'] ?? ''));
        $username = self::username((string)($p['username'] ?? ''));
        $email = self::email((string)($p['email'] ?? ''));

        if (!UserRole::tryFrom($role)) throw new ValidationException('Invalid role');
        if ($name === '') throw new ValidationException('Name is required');

        return [$role, $name, $username, $email];
    }

    // Validates one username so auth and admin flows use the same shared rule set. //
    public static function username(string $value): string
    {
        $username = strtolower(trim($value));

        if ($username === '') throw new ValidationException('Username is required');
        if (!preg_match('/^[a-z0-9._-]{3,120}$/', $username)) {
            throw new ValidationException('Username must be 3+ characters and use only letters, numbers, dots, underscores, or hyphens');
        }

        return $username;
    }

    // Validates one password plus confirmation pair used by reset and change-password flows. //
    public static function passwordConfirm(string $pass, string $confirm): string
    {
        $p = trim($pass);
        $c = trim($confirm);

        if ($p === '' || $c === '') throw new ValidationException('All fields are required');
        if ($p !== $c) throw new ValidationException('Passwords do not match');
        if (strlen($p) < 8) throw new ValidationException('Password must be at least 8 characters');

        return $p;
    }

    // Validates and normalizes one shared login payload. //
    public static function login(string $identifier, string $password): ValidatedLoginInput
    {
        $normalizedIdentifier = strtolower(trim($identifier));
        $validatedPassword = trim($password);

        if ($normalizedIdentifier === '' || $validatedPassword === '') {
            throw new ValidationException('Username/email and password are required');
        }

        return new ValidatedLoginInput($normalizedIdentifier, $validatedPassword);
    }

    // Validates and normalizes one public registration payload. //
    public static function registration(RegisterUserInput $input): ValidatedRegistrationInput
    {
        $name = trim($input->name);
        $password = self::strongPassword(self::passwordConfirm($input->password, $input->confirmPassword));
        $phone = trim($input->phone);
        $address = trim($input->address);

        if ($name === '' || $phone === '' || $address === '') {
            throw new ValidationException('All fields are required');
        }

        return new ValidatedRegistrationInput( $name, self::username($input->username), self::email($input->email),  $password, $phone,  $address,);
    }

    // Validates and normalizes one reset-password payload. //
    public static function resetPassword(string $token, string $pass, string $confirm): ValidatedResetPasswordInput
    {
        $tokenValue = trim($token);
        $password = self::strongPassword(self::passwordConfirm($pass, $confirm));

        if ($tokenValue === '') {
            throw new ValidationException('All fields are required');
        }

        return new ValidatedResetPasswordInput($tokenValue, $password);
    }

    // Validates and normalizes one email address. //
    public static function email(string $email): string
    {
        $normalizedEmail = self::normalizeEmail($email);

        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException('Enter a valid email');
        }

        return $normalizedEmail;
    }

    // Normalizes one email address for consistent comparison and storage. //
    public static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // Validates one password against the shared strength requirements. //
    public static function strongPassword(string $password): string
    {
        $validatedPassword = trim($password);

        if (strlen($validatedPassword) < 8) {
            throw new ValidationException('Password must be at least 8 characters');
        }

        if (!preg_match('/[A-Z]/', $validatedPassword)) {
            throw new ValidationException('Password must contain at least one uppercase letter (A-Z)');
        }

        if (!preg_match('/[a-z]/', $validatedPassword)) {
            throw new ValidationException('Password must contain at least one lowercase letter (a-z)');
        }

        if (!preg_match('/\d/', $validatedPassword)) {
            throw new ValidationException('Password must contain at least one number (0-9)');
        }

        if (!preg_match('/[^A-Za-z0-9]/', $validatedPassword)) {
            throw new ValidationException('Password must contain at least one symbol (e.g. ! @ # $)');
        }

        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($validatedPassword), $common, true)) {
            throw new ValidationException('Please choose a less common password');
        }

        return $validatedPassword;
    }
}
