<?php

namespace App\Framework;

use App\Enum\UserRole;
use App\Exceptions\Validation\InvalidEmailException;
use App\Exceptions\Validation\InvalidRoleException;
use App\Exceptions\Validation\InvalidUsernameException;
use App\Exceptions\Validation\MissingLoginCredentialsException;
use App\Exceptions\Validation\NameRequiredException;
use App\Exceptions\Validation\PasswordMissingLowercaseException;
use App\Exceptions\Validation\PasswordMissingNumberException;
use App\Exceptions\Validation\PasswordMissingSymbolException;
use App\Exceptions\Validation\PasswordMissingUppercaseException;
use App\Exceptions\Validation\PasswordTooCommonException;
use App\Exceptions\Validation\PasswordTooShortException;
use App\Exceptions\Validation\PasswordsDoNotMatchException;
use App\Exceptions\Validation\RequiredFieldsMissingException;
use App\Exceptions\Validation\UsernameRequiredException;
use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\ValidatedLoginInput;
use App\Models\Auth\ValidatedRegistrationInput;
use App\Models\Auth\ValidatedResetPasswordInput;

final class Validator
{
    /** Admin create user using the userEdit validation and requiring a password. */
    public static function userCreate(array $p): array
    {
        [$role, $name, $username, $email] = self::userEdit($p);
        $pass = self::strongPassword((string) ($p['password'] ?? ''));

        return [$role, $name, $username, $email, $pass];
    }

    /** Validates the shared admin edit-user input. */
    public static function userEdit(array $p): array
    {
        $role = trim((string)($p['role'] ?? ''));
        $name = trim((string)($p['name'] ?? ''));
        $username = self::username((string)($p['username'] ?? ''));
        $email = self::email((string)($p['email'] ?? ''));

        if (!UserRole::tryFrom($role)) throw new InvalidRoleException();
        if ($name === '') throw new NameRequiredException();

        return [$role, $name, $username, $email];
    }

    /** Validates a username so auth and admin flows use the same rule set. */
    public static function username(string $value): string
    {
        $username = strtolower(trim($value));

        if ($username === '') throw new UsernameRequiredException();
        if (!preg_match('/^[a-z0-9._-]{3,120}$/', $username)) {
            throw new InvalidUsernameException();
        }

        return $username;
    }

    /** Password + confirm validation (used by reset/change password flows) */
    public static function passwordConfirm(string $pass, string $confirm): string
    {
        $p = trim($pass);
        $c = trim($confirm);

        if ($p === '' || $c === '') throw new RequiredFieldsMissingException();
        if ($p !== $c) throw new PasswordsDoNotMatchException();
        if (strlen($p) < 8) throw new PasswordTooShortException();

        return $p;
    }

    // This method validates and normalizes the shared login input.
    public static function login(string $identifier, string $password): ValidatedLoginInput
    {
        $normalizedIdentifier = strtolower(trim($identifier));
        $validatedPassword = trim($password);

        if ($normalizedIdentifier === '' || $validatedPassword === '') {
            throw new MissingLoginCredentialsException();
        }

        return new ValidatedLoginInput($normalizedIdentifier, $validatedPassword);
    }

    // This method validates and normalizes the public registration input.
    public static function registration(RegisterUserInput $input): ValidatedRegistrationInput
    {
        $name = trim($input->name);
        $password = self::strongPassword(self::passwordConfirm($input->password, $input->confirmPassword));
        $phone = trim($input->phone);
        $address = trim($input->address);

        if ($name === '' || $phone === '' || $address === '') {
            throw new RequiredFieldsMissingException();
        }

        return new ValidatedRegistrationInput(
            $name,
            self::username($input->username),
            self::email($input->email),
            $password,
            $phone,
            $address,
        );
    }

    // This method validates and normalizes the reset password input.
    public static function resetPassword(string $token, string $pass, string $confirm): ValidatedResetPasswordInput
    {
        $tokenValue = trim($token);
        $password = self::strongPassword(self::passwordConfirm($pass, $confirm));

        if ($tokenValue === '') {
            throw new RequiredFieldsMissingException();
        }

        return new ValidatedResetPasswordInput($tokenValue, $password);
    }

    // This method validates and normalizes an email address.
    public static function email(string $email): string
    {
        $normalizedEmail = self::normalizeEmail($email);

        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidEmailException();
        }

        return $normalizedEmail;
    }

    // This method normalizes an email address for consistent comparison and storage.
    public static function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // This method checks whether a password matches the shared strength requirements.
    public static function strongPassword(string $password): string
    {
        $validatedPassword = trim($password);

        if (strlen($validatedPassword) < 8) {
            throw new PasswordTooShortException();
        }

        if (!preg_match('/[A-Z]/', $validatedPassword)) {
            throw new PasswordMissingUppercaseException();
        }

        if (!preg_match('/[a-z]/', $validatedPassword)) {
            throw new PasswordMissingLowercaseException();
        }

        if (!preg_match('/\d/', $validatedPassword)) {
            throw new PasswordMissingNumberException();
        }

        if (!preg_match('/[^A-Za-z0-9]/', $validatedPassword)) {
            throw new PasswordMissingSymbolException();
        }

        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($validatedPassword), $common, true)) {
            throw new PasswordTooCommonException();
        }

        return $validatedPassword;
    }
}
