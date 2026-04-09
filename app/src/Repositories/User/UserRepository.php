<?php

namespace App\Repositories\User;

use App\Framework\BaseRepository;
use App\Models\Database\User\User;
use App\Models\Admin\User\UserAdminFilter;
use App\Models\Admin\User\UserAdminFilterCatalog;

final class UserRepository extends BaseRepository implements IUserRepository
{
    /**
     * Full SELECT field list for User.
     */
    private const SELECT_FIELDS = '
        id,
        role,
        name,
        username,
        email,
        password_hash,
        phone,
        address,
        profile_image_path,
        reset_token_hash,
        reset_expires_at,
        created_at,
        email_verified_at,
        email_verify_token_hash,
        email_verify_expires_at,
        pending_password_hash,
        pending_password_token_hash,
        pending_password_expires_at
    ';

    /**
     * Maps one database row into the shared User model.
     */
    private function hydrateUserFromRow(array $row): User
    {
        return new User(
            (int) $row['id'],
            (string) $row['role'],
            (string) $row['name'],
            (string) ($row['username'] ?? ''),
            (string) $row['email'],
            (string) $row['password_hash'],
            $row['phone'] ?? null,
            $row['address'] ?? null,
            $row['profile_image_path'] ?? null,
            $row['reset_token_hash'] ?? null,
            $row['reset_expires_at'] ?? null,
            (string) ($row['created_at'] ?? ''),
            $row['email_verified_at'] ?? null,
            $row['email_verify_token_hash'] ?? null,
            $row['email_verify_expires_at'] ?? null,
            $row['pending_password_hash'] ?? null,
            $row['pending_password_token_hash'] ?? null,
            $row['pending_password_expires_at'] ?? null,
        );
    }

    /**
     * Returns the full admin user list without filters.
     *
     * @return User[]
     */
    public function findAllUsers(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users ORDER BY id DESC'
        );

        return array_map(fn($row) => $this->hydrateUserFromRow($row), $rows);
    }

    /**
     * Returns the admin users list using the current search, filter, and sort options.
     *
     * @return User[]
     */
    public function findForAdminListing(UserAdminFilter $filter): array
    {
        $where = [];
        $params = [];

        if ($filter->search !== '') {
            $where[] = '(LOWER(name) LIKE ? OR LOWER(username) LIKE ? OR LOWER(email) LIKE ?)';
            $searchTerm = '%' . strtolower($filter->search) . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($filter->role !== '') {
            $where[] = 'role = ?';
            $params[] = $filter->role;
        }

        if ($filter->verification === 'verified') {
            $where[] = 'email_verified_at IS NOT NULL';
        } elseif ($filter->verification === 'unverified') {
            $where[] = 'email_verified_at IS NULL';
        }

        $sql = 'SELECT ' . self::SELECT_FIELDS . ' FROM users';

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY ' . $this->resolveAdminSortColumn($filter) . ' ' . strtoupper($filter->sortDirection) . ', id DESC';

        $rows = $this->fetchAll($sql, $params);

        return array_map(fn($row) => $this->hydrateUserFromRow($row), $rows);
    }

    // Loads the available user filter values directly from the shared users table.
    public function buildAdminUserFilterCatalog(): UserAdminFilterCatalog
    {
        $roleRows = $this->fetchAll('SELECT DISTINCT role FROM users ORDER BY role ASC');
        $roles = array_values(array_filter(array_map(
            static fn(array $row): string => trim((string) ($row['role'] ?? '')),
            $roleRows
        )));

        $verificationOptions = [];
        $verifiedCount = $this->fetch('SELECT COUNT(*) AS count FROM users WHERE email_verified_at IS NOT NULL');
        $unverifiedCount = $this->fetch('SELECT COUNT(*) AS count FROM users WHERE email_verified_at IS NULL');

        if ((int) ($verifiedCount['count'] ?? 0) > 0) {
            $verificationOptions[] = 'verified';
        }

        if ((int) ($unverifiedCount['count'] ?? 0) > 0) {
            $verificationOptions[] = 'unverified';
        }

        return new UserAdminFilterCatalog(
            roles: $roles,
            verificationOptions: $verificationOptions,
        );
    }

    // Finds one user by numeric identifier for edit and profile flows.
    public function findUserById(int $id): ?User
    {
        $row = $this->fetch('SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE id=?', [$id]);
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    /**
     * @param int[] $ids
     * @return array<int, User>
     */
    // Loads several users by id for admin order and ticket flows.
    public function findUsersByIds(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE id IN (' . $this->buildPlaceholders($ids) . ')',
            $ids
        );

        $users = [];

        foreach ($rows as $row) {
            $user = $this->hydrateUserFromRow($row);
            $users[$user->id] = $user;
        }

        return $users;
    }

    // Finds a user by email using a normalized lowercase lookup.
    public function findByEmail(string $email): ?User
    {
        $normalizedEmail = strtolower(trim($email));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE LOWER(email)=? LIMIT 1',
            [$normalizedEmail]
        );
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Finds a user by username using a normalized lowercase lookup.
    public function findByUsername(string $username): ?User
    {
        $normalizedUsername = strtolower(trim($username));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE LOWER(username)=? LIMIT 1',
            [$normalizedUsername]
        );
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Finds a user by login identifier so auth can support both email and username.
    public function findByLoginIdentifier(string $identifier): ?User
    {
        $normalizedIdentifier = strtolower(trim($identifier));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE LOWER(email)=? OR LOWER(username)=? LIMIT 1',
            [$normalizedIdentifier, $normalizedIdentifier]
        );
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Inserts a new user row into the shared users table.
    public function createUser(User $user): int
    {
        $email = strtolower(trim($user->email));
        $username = strtolower(trim($user->username));
        $this->exec(
            'INSERT INTO users (role, name, username, email, password_hash, phone, address, profile_image_path, email_verified_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$user->role, $user->name, $username, $email, $user->password_hash, $user->phone, $user->address, $user->profile_image_path, $user->email_verified_at ?? null]
        );

        return $this->insertId();
    }

    // Updates an existing user and only writes the password when one is supplied.
    public function updateUser(int $id, User $user): void
    {
        if ($user->password_hash !== '') {
            $this->updateWithPassword($id, $user);
            return;
        }

        $email = strtolower(trim($user->email));
        $username = strtolower(trim($user->username));
        $this->exec(
            'UPDATE users SET role=?, name=?, username=?, email=?, phone=?, address=?, profile_image_path=?, email_verified_at=? WHERE id=?',
            [$user->role, $user->name, $username, $email, $user->phone, $user->address, $user->profile_image_path, $user->email_verified_at ?? null, $id]
        );
    }

    // Deletes a user row from the shared users table.
    public function deleteUserById(int $id): void
    {
        $this->exec('DELETE FROM users WHERE id=?', [$id]);
    }

    // Updates only the stored password hash for the selected user.
    public function updatePassword(int $id, string $hash): void
    {
        $this->exec(
            'UPDATE users SET password_hash=?, pending_password_hash=NULL, pending_password_token_hash=NULL, pending_password_expires_at=NULL WHERE id=?',
            [$hash, $id]
        );
    }

    // Stores the password reset token and expiry for the selected user.
    public function setResetToken(int $id, string $hash, string $exp): void
    {
        $this->exec('UPDATE users SET reset_token_hash=?, reset_expires_at=? WHERE id=?', [$hash, $exp, $id]);
    }

    // Clears the password reset token fields after a successful reset or expiry.
    public function clearResetToken(int $id): void
    {
        $this->exec('UPDATE users SET reset_token_hash=NULL, reset_expires_at=NULL WHERE id=?', [$id]);
    }

    // Finds a user by a currently valid password reset token.
    public function findByResetToken(string $token): ?User
    {
        $tokenHash = hash('sha256', trim($token));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE reset_token_hash=? AND reset_expires_at>=NOW() LIMIT 1',
            [$tokenHash]
        );
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Stores the pending password hash and the verification token for the selected user.
    public function setPendingPasswordChange(int $id, string $passwordHash, string $tokenHash, string $exp): void
    {
        $this->exec(
            'UPDATE users SET pending_password_hash=?, pending_password_token_hash=?, pending_password_expires_at=? WHERE id=?',
            [$passwordHash, $tokenHash, $exp, $id]
        );
    }

    // Clears the pending password change data after success or cancellation.
    public function clearPendingPasswordChange(int $id): void
    {
        $this->exec(
            'UPDATE users SET pending_password_hash=NULL, pending_password_token_hash=NULL, pending_password_expires_at=NULL WHERE id=?',
            [$id]
        );
    }

    // Finds a user by a currently valid password change verification token.
    public function findByPendingPasswordChangeToken(string $token): ?User
    {
        $tokenHash = hash('sha256', trim($token));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE pending_password_token_hash=? AND pending_password_expires_at>=NOW() LIMIT 1',
            [$tokenHash]
        );

        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Applies the stored pending password hash and clears the pending change token fields.
    public function applyPendingPasswordChange(int $id): void
    {
        $this->exec(
            'UPDATE users SET password_hash=pending_password_hash, pending_password_hash=NULL, pending_password_token_hash=NULL, pending_password_expires_at=NULL WHERE id=? AND pending_password_hash IS NOT NULL',
            [$id]
        );
    }

    // Stores the email verification token and expiry for the selected user.
    public function setEmailVerifyToken(int $id, string $hash, string $exp): void
    {
        $this->exec('UPDATE users SET email_verify_token_hash=?, email_verify_expires_at=? WHERE id=?', [$hash, $exp, $id]);
    }

    // Clears the email verification token fields after the email has been confirmed.
    public function clearEmailVerifyToken(int $id): void
    {
        $this->exec('UPDATE users SET email_verify_token_hash=NULL, email_verify_expires_at=NULL WHERE id=?', [$id]);
    }

    // Finds a user by a currently valid email verification token.
    public function findByEmailVerifyToken(string $token): ?User
    {
        $tokenHash = hash('sha256', trim($token));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE email_verify_token_hash=? AND email_verify_expires_at>=NOW() LIMIT 1',
            [$tokenHash]
        );
        return $row ? $this->hydrateUserFromRow($row) : null;
    }

    // Marks the selected user as email-verified and clears the pending token fields.
    public function markEmailVerified(int $id): void
    {
        $this->exec(
            'UPDATE users SET email_verified_at=NOW(), email_verify_token_hash=NULL, email_verify_expires_at=NULL WHERE id=?',
            [$id]
        );
    }

    // Updates a user and also writes the new password hash in the same query.
    private function updateWithPassword(int $id, User $user): void
    {
        $email = strtolower(trim($user->email));
        $username = strtolower(trim($user->username));
        $this->exec(
            'UPDATE users SET role=?, name=?, username=?, email=?, password_hash=?, phone=?, address=?, profile_image_path=?, email_verified_at=? WHERE id=?',
            [$user->role, $user->name, $username, $email, $user->password_hash, $user->phone, $user->address, $user->profile_image_path, $user->email_verified_at ?? null, $id]
        );
    }

    // Resolves the safe SQL column to use for the requested admin sort option.
    private function resolveAdminSortColumn(UserAdminFilter $filter): string
    {
        return match ($filter->sortBy) {
            'name' => 'name',
            'username' => 'username',
            'email' => 'email',
            'role' => 'role',
            default => 'created_at',
        };
    }
}


