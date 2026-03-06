<?php

namespace App\Services;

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

    public function all(): array
    {
        return $this->users->all();
    }

    public function find(int $id): User
    {
        return $this->needUser($id);
    }

    public function getProfile(int $userId): User
    {
        return $this->needUser($userId);
    }

    /** Admin create user (password required) */
    public function create(array $post): void
    {
        [$r, $n, $e, $p] = Validator::userCreate($post);

        // ✅ enforce only valid roles
        $r = ($r === 'admin') ? 'admin' : 'visitor';

        // ✅ normalize email + prevent duplicates
        $e = strtolower(trim($e));
        if ($this->users->findByEmail($e)) {
            throw new \Exception('Email already exists');
        }

        $this->users->create($this->newUser($r, $n, $e, $p, $post));
    }

    /** Admin edit user (NO password) */
    public function update(int $id, array $post): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');

        [$r, $n, $e] = Validator::userEdit($post);

        // ✅ enforce only valid roles
        $r = ($r === 'admin') ? 'admin' : 'visitor';

        $e = strtolower(trim($e));

        // ✅ prevent changing to an email that belongs to someone else
        $existing = $this->users->findByEmail($e);
        if ($existing && $existing->id !== $id) {
            throw new \Exception('Email already exists');
        }

        $this->users->update($id, $this->editUser($id, $r, $n, $e, $post));
    }

    public function delete(int $id): void
    {
        if ($id <= 0) throw new \Exception('Invalid user');
        $this->users->delete($id);
    }

    private function needUser(int $id): User
    {
        $u = $id > 0 ? $this->users->find($id) : null;
        if (!$u) throw new \Exception('User not found');
        return $u;
    }

    private function newUser(string $role, string $name, string $email, string $pass, array $post): User
    {
        // ✅ Admin-created users should be able to login immediately
        //    (because login requires email_verified_at not null)
        $verifiedAt = date('Y-m-d H:i:s');

        return new User(
            0,
            $role,
            $name,
            $email,
            password_hash($pass, PASSWORD_DEFAULT),
            $this->opt($post, 'phone'),
            $this->opt($post, 'address'),
            null,
            null,
            '',
            $verifiedAt,   // email_verified_at
            null,          // email_verify_token_hash
            null           // email_verify_expires_at
        );
    }

    /** edit user without touching password_hash */
    private function editUser(int $id, string $role, string $name, string $email, array $post): User
    {
        // keep verification status as-is
        $existing   = $this->needUser($id);
        $verifiedAt = $existing->email_verified_at ?? null;

        return new User(
            $id,
            $role,
            $name,
            $email,
            '', // empty means "don’t update password"
            $this->opt($post, 'phone'),
            $this->opt($post, 'address'),
            null,
            null,
            '',
            $verifiedAt,
            null,
            null
        );
    }

    private function opt(array $p, string $k): ?string
    {
        $v = trim((string)($p[$k] ?? ''));
        return $v === '' ? null : $v;
    }
}