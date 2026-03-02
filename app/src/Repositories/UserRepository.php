<?php

namespace App\Repositories;

use App\Framework\BaseRepository;
use App\Models\User;

final class UserRepository extends BaseRepository implements IUserRepository
{
    public function all(): array
    {
        $rows = $this->fetchAll(
            "SELECT id,role,name,email,phone,address,created_at,email_verified_at
             FROM users ORDER BY id DESC"
        );
        return array_map(fn($r) => $this->mapUserListRow($r), $rows);
    }

    public function find(int $id): ?User
    {
        $r = $this->fetchOne("SELECT * FROM users WHERE id=?", [$id]);
        return $r ? $this->mapUserRow($r) : null;
    }

    // case-insensitive email lookup
    public function findByEmail(string $email): ?User
    {
        $e = strtolower(trim($email));
        $r = $this->fetchOne("SELECT * FROM users WHERE LOWER(email)=? LIMIT 1", [$e]);
        return $r ? $this->mapUserRow($r) : null;
    }

    public function create(User $u): int
    {
        $email = strtolower(trim($u->email));
        return $this->insertId(
            "INSERT INTO users (role,name,email,password_hash,phone,address,email_verified_at)
             VALUES (?,?,?,?,?,?,?)",
            [$u->role, $u->name, $email, $u->password_hash, $u->phone, $u->address, $u->email_verified_at ?? null]
        );
    }

    public function update(int $id, User $u): void
    {
        if ($u->password_hash !== '') {
            $this->updateWithPassword($id, $u);
            return;
        }
        $email = strtolower(trim($u->email));
        $this->exec(
            "UPDATE users SET role=?, name=?, email=?, phone=?, address=?, email_verified_at=? WHERE id=?",
            [$u->role, $u->name, $email, $u->phone, $u->address, $u->email_verified_at ?? null, $id]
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
        $h = hash('sha256', trim($token));
        $r = $this->fetchOne(
            "SELECT * FROM users WHERE reset_token_hash=? AND reset_expires_at>=NOW() LIMIT 1",
            [$h]
        );
        return $r ? $this->mapUserRow($r) : null;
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
        $h = hash('sha256', trim($token));
        $r = $this->fetchOne(
            "SELECT * FROM users WHERE email_verify_token_hash=? AND email_verify_expires_at>=NOW() LIMIT 1",
            [$h]
        );
        return $r ? $this->mapUserRow($r) : null;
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
    private function updateWithPassword(int $id, User $u): void
    {
        $email = strtolower(trim($u->email));
        $this->exec(
            "UPDATE users SET role=?, name=?, email=?, password_hash=?, phone=?, address=?, email_verified_at=? WHERE id=?",
            [$u->role, $u->name, $email, $u->password_hash, $u->phone, $u->address, $u->email_verified_at ?? null, $id]
        );
    }

    private function mapUserRow(array $r): User
    {
        return new User(
            (int)$r['id'],
            (string)$r['role'],
            (string)$r['name'],
            (string)$r['email'],
            (string)$r['password_hash'],
            $r['phone'] ?? null,
            $r['address'] ?? null,
            $r['reset_token_hash'] ?? null,
            $r['reset_expires_at'] ?? null,
            (string)($r['created_at'] ?? ''),
            $r['email_verified_at'] ?? null,
            $r['email_verify_token_hash'] ?? null,
            $r['email_verify_expires_at'] ?? null
        );
    }

    private function mapUserListRow(array $r): User
    {
        return new User(
            (int)$r['id'],
            (string)$r['role'],
            (string)$r['name'],
            (string)$r['email'],
            '',
            $r['phone'] ?? null,
            $r['address'] ?? null,
            null,
            null,
            (string)($r['created_at'] ?? ''),
            $r['email_verified_at'] ?? null,
            null,
            null
        );
    }
}