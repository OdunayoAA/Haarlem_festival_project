<?php

namespace App\Services\User;

use App\Enum\UserRole;
use App\Framework\Validator;
use App\Models\User;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;

final class UserService implements IUserService
{
    public static function createDefault(): self
    {
        return new self(new UserRepository());
    }

    public function __construct(private IUserRepository $users) {}

    // a service class that contains all business logic related to users, such as creating, updating, deleting, and retrieving user data. It interacts with the IUserRepository to perform database operations and includes validation and error handling to ensure data integrity and proper application flow.
    /**
     * @return User[]
     */
    public function all(): array
    {
        return $this->users->all();
    }

    public function find(int $id): User
    {
        $user = $id > 0 ? $this->users->find($id) : null;
        if (!$user) throw new \Exception('User not found');
        return $user;
    }

    public function create(array $post): void
    {
        [$roleValue, $name, $email, $plainPassword] = Validator::userCreate($post);
        if (!UserRole::tryFrom($roleValue)) throw new \Exception('Invalid role');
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

    public function update(int $id, array $post): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');
        [$roleValue, $name, $email] = Validator::userEdit($post);
        if (!UserRole::tryFrom($roleValue)) throw new \Exception('Invalid role');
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
            '', // empty means don't update password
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

    public function delete(int $id): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');
        $this->users->delete($id);
    }

    private function optionalField(array $input, string $key): ?string
    {
        $value = trim((string)($input[$key] ?? ''));
        return $value === '' ? null : $value;
    }
}
