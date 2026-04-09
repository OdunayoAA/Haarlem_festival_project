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

    public function findUserById(int $id): ?User;

    /**
     * @param int[] $ids
     * @return array<int, User>
     */
    public function findUsersByIds(array $ids): array;

    public function findByEmail(string $email): ?User;

    public function findByUsername(string $username): ?User;

    public function findByLoginIdentifier(string $identifier): ?User;

    /** returns new user id */
    public function createUser(User $user): int;

    public function updateUser(int $id, User $user): void;

    public function deleteUserById(int $id): void;

    public function updatePassword(int $id, string $hash): void;

    public function setResetToken(int $id, string $hash, string $exp): void;

    public function clearResetToken(int $id): void;

    public function findByResetToken(string $token): ?User;

    public function setPendingPasswordChange(int $id, string $passwordHash, string $tokenHash, string $exp): void;

    public function clearPendingPasswordChange(int $id): void;

    public function findByPendingPasswordChangeToken(string $token): ?User;

    public function applyPendingPasswordChange(int $id): void;

    public function setEmailVerifyToken(int $id, string $hash, string $exp): void;

    public function clearEmailVerifyToken(int $id): void;

    public function findByEmailVerifyToken(string $token): ?User;

    public function markEmailVerified(int $id): void;
}


