<?php
namespace App\Services\Auth;

interface IAuthService
{
    public function login(string $email, string $pass): array;

    public function logout(): void;

    // returns void because registration requires verification first
    public function registerUser(string $name, string $email, string $pass,string $confirm, string $phone, string $address): void;

    // Email verification
    public function verifyEmail(string $token): void;

    // Password reset
    public function createResetToken(string $email): void;

    public function resetPassword(string $token, string $pass, string $confirm): void;
    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void;
}