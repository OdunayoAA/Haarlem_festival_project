<?php
namespace App\Services\Auth;

use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\RegistrationCaptchaChallenge;

interface IAuthService
{
    public function login(string $identifier, string $pass): array;

    public function logout(): void;

    public function createRegistrationCaptcha(): RegistrationCaptchaChallenge;

    // returns void because registration requires verification first //
    public function registerUser(RegisterUserInput $input, string $remoteIp = ''): void;

    // Email verification //
    public function verifyEmail(string $token): void;

    // Password reset //
    public function createResetToken(string $email): void;

    public function resetPassword(string $token, string $pass, string $confirm): void;
    public function requestPasswordChange(int $userId, string $currentPassword, string $newPassword, string $confirmPassword): void;
    public function verifyPasswordChange(string $token): void;
    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void;
}
