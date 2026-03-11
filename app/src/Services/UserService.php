<?php

namespace App\Services;

use App\Enum\UserRole;
use App\Framework\Validator;
use App\Models\User;
use App\Repositories\IUserRepository;
use App\Repositories\UserRepository;

final class UserService implements IUserService
{
    public static function createDefault(): self
    {
        return new self(new UserRepository());
    }

    public function __construct(private IUserRepository $users) {}

    // a service class that contains all business logic related to users, such as creating, updating, deleting, and retrieving user data. It interacts with the IUserRepository to perform database operations and includes validation and error handling to ensure data integrity and proper application flow.
    public function all(): array
    {
        return $this->users->all();
    }

    // calls requireUserById to fetch the user and throws an exception if not found, which is then handled by the controller to provide user feedback.
    public function find(int $id): User
    {
        return $this->requireUserById($id);
    }

    /** Admin create user */
    public function create(array $post): void
    {
        [$roleValue, $name, $email, $plainPassword] = Validator::userCreate($post);
        if (!UserRole::tryFrom($roleValue)) throw new \Exception('Invalid role');

        // normalize email + prevent duplicates
        $email = strtolower(trim($email));
        if ($this->users->findByEmail($email)) {
            throw new \Exception('Email already exists');
        }

        $this->users->create($this->buildCreatedUser($roleValue, $name, $email, $plainPassword, $post));
    }

    // Admin edit user
    public function update(int $id, array $post): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');

        [$roleValue, $name, $email] = Validator::userEdit($post);
        if (!UserRole::tryFrom($roleValue)) throw new \Exception('Invalid role');

        $email = strtolower(trim($email));

        // ✅ prevent changing to an email that belongs to someone else
        $existing = $this->users->findByEmail($email);
        if ($existing && $existing->id !== $id) {
            throw new \Exception('Email already exists');
        }

        $this->users->update($id, $this->buildUpdatedUser($id, $roleValue, $name, $email, $post));
    }

    public function delete(int $id): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');
        $this->users->delete($id);
    }

    // helper method to fetch a user by ID and throw an exception if not found, used by both find() and buildUpdatedUser() to ensure consistent error handling when a user is not found.
    private function requireUserById(int $id): User
    {
        $user = $id > 0 ? $this->users->find($id) : null;
        if (!$user) throw new \Exception('User not found');
        return $user;
    }

    // helper method to build a User object for creation, hashing the password and setting email_verified_at to the current timestamp to allow immediate login for admin-created users.
    private function buildCreatedUser(string $role, string $name, string $email, string $plainPassword, array $input): User
    {
        // Admin-created users should be able to login immediately
        //    (because login requires email_verified_at not null)
        $verifiedAt = date('Y-m-d H:i:s');

        return new User(
            0,
            $role,
            $name,
            $email,
            password_hash($plainPassword, PASSWORD_DEFAULT),
            $this->optionalField($input, 'phone'),
            $this->optionalField($input, 'address'),
            null,
            null,
            '',
            $verifiedAt,   // email_verified_at
            null,          // email_verify_token_hash
            null           // email_verify_expires_at
        );
    }

    /** edit user without touching password_hash */
    private function buildUpdatedUser(int $id, string $role, string $name, string $email, array $input): User
    {
        // keep verification status as-is
        $existing   = $this->requireUserById($id);
        $verifiedAt = $existing->email_verified_at ?? null;

        return new User(
            $id,
            $role,
            $name,
            $email,
            '', // empty means "don’t update password"
            $this->optionalField($input, 'phone'),
            $this->optionalField($input, 'address'),
            null,
            null,
            '',
            $verifiedAt,
            null,
            null
        );
    }

    // helper method to handle optional fields that can be null if empty, used for phone and address in user creation and update.
    private function optionalField(array $input, string $key): ?string
    {
        $value = trim((string)($input[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
