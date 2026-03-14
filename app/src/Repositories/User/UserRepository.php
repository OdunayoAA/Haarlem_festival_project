<?php

namespace App\Repositories\User;

use App\Framework\BaseRepository;
use App\Models\User;

final class UserRepository extends BaseRepository implements IUserRepository
{
    /**
     * Full SELECT field list for User.
     */
    private const SELECT_FIELDS = '
        id,
        role,
        name,
        email,
        password_hash,
        phone,
        address,
        reset_token_hash,
        reset_expires_at,
        created_at,
        email_verified_at,
        email_verify_token_hash,
        email_verify_expires_at
    ';

    /**
     * Map a DB row to a User model.
     */
    private function mapRowToUser(array $row): User
    {
        return new User(
            (int)$row['id'],
            (string)$row['role'],
            (string)$row['name'],
            (string)$row['email'],
            (string)$row['password_hash'],
            $row['phone'] ?? null,
            $row['address'] ?? null,
            $row['reset_token_hash'] ?? null,
            $row['reset_expires_at'] ?? null,
            (string)($row['created_at'] ?? ''),
            $row['email_verified_at'] ?? null,
            $row['email_verify_token_hash'] ?? null,
            $row['email_verify_expires_at'] ?? null
        );
    }
    public function all(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users ORDER BY id DESC'
        );
        return array_map(fn($row) => $this->mapRowToUser($row), $rows);
    }

    public function find(int $id): ?User
    {
        $row = $this->fetch("SELECT * FROM users WHERE id=?", [$id]);
        return $row ? $this->mapRowToUser($row) : null;
    }

    // case-insensitive email lookup
    public function findByEmail(string $email): ?User
    {
        $normalizedEmail = strtolower(trim($email));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE LOWER(email)=? LIMIT 1',
            [$normalizedEmail]
        );
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function create(User $user): int
    {
        $email = strtolower(trim($user->email));
        return $this->insertId(
            "INSERT INTO users (role,name,email,password_hash,phone,address,email_verified_at)
             VALUES (?,?,?,?,?,?,?)",
            [$user->role, $user->name, $email, $user->password_hash, $user->phone, $user->address, $user->email_verified_at ?? null]
        );
    }

    public function update(int $id, User $user): void
    {
        if ($user->password_hash !== '') {
            $this->updateWithPassword($id, $user);
            return;
        }
        $email = strtolower(trim($user->email));
        $this->exec(
            "UPDATE users SET role=?, name=?, email=?, phone=?, address=?, email_verified_at=? WHERE id=?",
            [$user->role, $user->name, $email, $user->phone, $user->address, $user->email_verified_at ?? null, $id]
        );
    }

    public function delete(int $id): void
    {
        $this->exec("DELETE FROM users WHERE id=?", [$id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->exec("UPDATE users SET password_hash=? WHERE id=?", [$hash, $id]);
    }

    // -----------------------------
    // Password reset tokens
    // -----------------------------
    public function setResetToken(int $id, string $hash, string $exp): void
    {
        $this->exec("UPDATE users SET reset_token_hash=?, reset_expires_at=? WHERE id=?", [$hash, $exp, $id]);
    }

    public function clearResetToken(int $id): void
    {
        $this->exec("UPDATE users SET reset_token_hash=NULL, reset_expires_at=NULL WHERE id=?", [$id]);
    }

    public function findByResetToken(string $token): ?User
    {
        $tokenHash = hash('sha256', trim($token));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE reset_token_hash=? AND reset_expires_at>=NOW() LIMIT 1',
            [$tokenHash]
        );
        return $row ? $this->mapRowToUser($row) : null;
    }

    // -----------------------------
    // Email verification
    // -----------------------------
    public function setEmailVerifyToken(int $id, string $hash, string $exp): void
    {
        $this->exec("UPDATE users SET email_verify_token_hash=?, email_verify_expires_at=? WHERE id=?", [$hash, $exp, $id]);
    }

    public function clearEmailVerifyToken(int $id): void
    {
        $this->exec("UPDATE users SET email_verify_token_hash=NULL, email_verify_expires_at=NULL WHERE id=?", [$id]);
    }

    public function findByEmailVerifyToken(string $token): ?User
    {
        $tokenHash = hash('sha256', trim($token));
        $row = $this->fetch(
            'SELECT ' . self::SELECT_FIELDS . ' FROM users WHERE email_verify_token_hash=? AND email_verify_expires_at>=NOW() LIMIT 1',
            [$tokenHash]
        );
        return $row ? $this->mapRowToUser($row) : null;
    }

    public function markEmailVerified(int $id): void
    {
        $this->exec(
            "UPDATE users SET email_verified_at=NOW(), email_verify_token_hash=NULL, email_verify_expires_at=NULL WHERE id=?",
            [$id]
        );
    }

    // -----------------------------
    // Helpers
    // -----------------------------
    private function updateWithPassword(int $id, User $user): void
    {
        $email = strtolower(trim($user->email));
        $this->exec(
            "UPDATE users SET role=?, name=?, email=?, password_hash=?, phone=?, address=?, email_verified_at=? WHERE id=?",
            [$user->role, $user->name, $email, $user->password_hash, $user->phone, $user->address, $user->email_verified_at ?? null, $id]
        );
    }

    // ...existing code...
}