<?php
namespace App\Repositories\User;

use App\Models\Database\User\User;
use App\Models\Admin\User\UserAdminFilter;
use App\Models\Admin\User\UserAdminFilterCatalog;

interface IUserRepository
{
    /** @return User[] */
    public function findAllUsers(): array;

    /** @return User[] */
    public function findForAdminListing(UserAdminFilter $filter): array;

    public function buildAdminUserFilterCatalog(): UserAdminFilterCatalog;

    public function findUserById(int $userId): ?User;

    /**
     * @param int[] $ids
     * @return array<int, User>
     */
    public function findUsersByIds(array $ids): array;

    public function findByEmail(string $email): ?User;

    public function findByUsername(string $username): ?User;

    public function findByLoginIdentifier(string $identifier): ?User;

    // returns new user id //
    public function createUser(User $user): int;

    public function updateUser(int $userId, User $user): void;

    public function deleteUserById(int $userId): void;

    public function updatePassword(int $userId, string $hash): void;

    public function setResetToken(int $userId, string $hash, string $expiresAt): void;

    public function clearResetToken(int $userId): void;

    public function findByResetToken(string $token): ?User;

    public function setPendingPasswordChange(int $userId, string $passwordHash, string $tokenHash, string $expiresAt): void;

    public function findByPendingPasswordChangeToken(string $token): ?User;

    public function applyPendingPasswordChange(int $userId): void;

    public function setEmailVerifyToken(int $userId, string $hash, string $expiresAt): void;

    public function findByEmailVerifyToken(string $token): ?User;

    public function markEmailVerified(int $userId): void;
}


