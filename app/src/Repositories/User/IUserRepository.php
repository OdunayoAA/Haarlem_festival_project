<?php
namespace App\Repositories\User;

use App\Models\User;

interface IUserRepository
{
    /** @return User[] */
    public function all(): array;

    public function find(int $id): ?User;

    public function findByEmail(string $email): ?User;

    /** returns new user id */
    public function create(User $user): int;

    public function update(int $id, User $user): void;

    public function delete(int $id): void;

    public function updatePassword(int $id, string $hash): void;

    // Password reset tokens
    public function setResetToken(int $id, string $hash, string $exp): void;

    public function clearResetToken(int $id): void;

    public function findByResetToken(string $token): ?User;

    // Email verification
    public function setEmailVerifyToken(int $id, string $hash, string $exp): void;

    public function clearEmailVerifyToken(int $id): void;

    public function findByEmailVerifyToken(string $token): ?User;

    public function markEmailVerified(int $id): void;
}