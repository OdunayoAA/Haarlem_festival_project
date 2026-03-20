<?php

namespace App\Services\User;

use App\Enum\UserRole;
use App\Framework\Validator;
use App\Models\User\User;
use App\Models\User\UserAdminFilter;
use App\Models\User\UserAdminListing;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class UserService implements IUserService
{
    public static function createDefault(): self
    {
        return new self(new UserRepository());
    }

    public function __construct(private IUserRepository $users) {}

    // Returns the full users list for older flows that still need the unfiltered collection.
    /**
     * @return User[]
     */
    public function all(): array
    {
        return $this->users->all();
    }

    // Returns the filtered and sorted admin listing used by the user management screen.
    public function getAdminListing(UserAdminFilter $filter): UserAdminListing
    {
        $users = $this->users->findForAdminListing($filter);
        $catalog = $this->users->getAdminFilterCatalog();

        return new UserAdminListing(
            users: $users,
            filter: $filter,
            catalog: $catalog,
            totalCount: count($users),
        );
    }

    // Loads one user and throws a business error when the id is invalid or missing.
    public function find(int $id): User
    {
        $user = $id > 0 ? $this->users->find($id) : null;
        if (!$user) {
            throw new \Exception('User not found');
        }
        return $user;
    }

    // Validates and creates a new admin-managed user in the shared users table.
    public function create(array $post): void
    {
        [$roleValue, $name, $email, $plainPassword] = Validator::userCreate($post);
        if (!UserRole::tryFrom($roleValue)) {
            throw new \Exception('Invalid role');
        }
        $email = strtolower(trim($email));
        if ($this->users->findByEmail($email)) {
            throw new \Exception('Email already exists');
        }
        $verifiedAt = date('Y-m-d H:i:s');
        $user = new User(
            0,
            $roleValue,
            $name,
            $email,
            password_hash($plainPassword, PASSWORD_DEFAULT),
            $this->optionalField($post, 'phone'),
            $this->optionalField($post, 'address'),
            null,
            null,
            '',
            $verifiedAt,
            null,
            null
        );
        $this->users->create($user);
    }

    // Validates and updates an existing admin-managed user.
    public function update(int $id, array $post): void
    {
        if ($id <= 0) {
            throw new \Exception('Invalid user');
        }
        [$roleValue, $name, $email] = Validator::userEdit($post);
        if (!UserRole::tryFrom($roleValue)) {
            throw new \Exception('Invalid role');
        }
        $email = strtolower(trim($email));
        $existing = $this->users->findByEmail($email);
        if ($existing && $existing->id !== $id) {
            throw new \Exception('Email already exists');
        }
        $existingUser = $this->find($id);
        $verifiedAt = $existingUser->email_verified_at ?? null;
        $user = new User(
            $id,
            $roleValue,
            $name,
            $email,
            '',
            $this->optionalField($post, 'phone'),
            $this->optionalField($post, 'address'),
            null,
            null,
            '',
            $verifiedAt,
            null,
            null
        );
        $this->users->update($id, $user);
    }

    // Deletes a user after the admin request has been validated.
    public function delete(int $id): void
    {
        if ($id <= 0) {
            throw new \Exception('Invalid user');
        }
        $this->users->delete($id);
    }

    // Normalizes optional form fields so empty strings become null values.
    private function optionalField(array $input, string $key): ?string
    {
        $value = trim((string) ($input[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
