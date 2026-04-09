<?php

namespace App\Services\Auth;

use App\Enum\UserRole;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use App\Framework\Validator;
use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\RegistrationCaptchaChallenge;
use App\Models\Auth\ValidatedRegistrationInput;
use App\Models\Database\User\User;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Services\Captcha\GoogleRecaptchaService;
use App\Services\Captcha\IGoogleRecaptchaService;
use App\Services\Mail\IMailService;
use App\Services\Mail\MailService;

final class AuthService implements IAuthService
{
    private IUserRepository $users;
    private IMailService $mail;
    private IGoogleRecaptchaService $captcha;

    public static function createDefault(): self
    {
        return new self(
            new UserRepository(),
            MailService::createDefault(),
            GoogleRecaptchaService::createDefault(),
        );
    }

    // Creates the auth service with the shared repository, mail, and captcha dependencies. //
    public function __construct(IUserRepository $users, IMailService $mail, IGoogleRecaptchaService $captcha)
    {
        $this->users = $users;
        $this->mail = $mail;
        $this->captcha = $captcha;
    }

    // Authenticates one user using either their email address or username. //
    public function login(string $identifier, string $pass): array
    {
        $input = Validator::login($identifier, $pass);

        $user = $this->users->findByLoginIdentifier($input->identifier);
        if (!$user || !password_verify($input->password, $user->password_hash)) {
            throw new UnauthorizedException('Invalid username/email or password');
        }

        if (($user->email_verified_at ?? null) === null) {
            throw new ConflictException('Please verify your email before logging in.');
        }

        return $this->sessionUser($user);
    }

    // Logs the current user out of the PHP session. //
    public function logout(): void
    {
        unset($_SESSION['user']);
    }

    // Creates a fresh registration captcha challenge for the public sign-up form. //
    public function createRegistrationCaptcha(): RegistrationCaptchaChallenge
    {
        return $this->captcha->createChallenge();
    }

    // Registers one unverified user and sends the email verification link. //
    public function registerUser(RegisterUserInput $input, string $remoteIp = ''): void
    {
        $this->captcha->validateResponse($input->captchaResponse, $remoteIp);
        $validatedInput = Validator::registration($input);

        if ($this->users->findByEmail($validatedInput->email)) {
            throw new ConflictException("Email already exists. Please login or use 'Forgot password'.");
        }

        if ($this->users->findByUsername($validatedInput->username)) {
            throw new ConflictException('Username already exists. Please choose another username.');
        }

        try {
            $id = $this->users->createUser($this->newUser($validatedInput));
        } catch (\PDOException $exception) {
            if (($exception->getCode() ?? '') === '23000') {
                throw new ConflictException('Email or username already exists. Please use another one.');
            }
            throw $exception;
        }

        $user = $this->users->findUserById($id);
        if (!$user) {
            throw new ConflictException('Registration failed.');
        }

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    // Verifies one submitted email verification token. //
    public function verifyEmail(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') throw new ValidationException('Missing verification token');

        $user = $this->users->findByEmailVerifyToken($tokenValue);
        if (!$user) throw new UnauthorizedException('Invalid or expired verification link');

        $this->users->markEmailVerified($user->id);
    }

    // Creates one password-reset token for the submitted email address. //
    public function createResetToken(string $email): void
    {
        $email = Validator::email($email);

        $user = $this->users->findByEmail($email);
        if (!$user) return;

        [$token, $tokenHash, $expiresAt] = $this->createResetTokenData();
        $this->users->setResetToken($user->id, $tokenHash, $expiresAt);

        $this->mail->sendResetLink($user->email, $token);
    }

    // Resets one password from the submitted token and confirmed password. //
    public function resetPassword(string $token, string $pass, string $confirm): void
    {
        $input = Validator::resetPassword($token, $pass, $confirm);

        $user = $this->users->findByResetToken($input->token);
        if (!$user) throw new UnauthorizedException('Invalid or expired token');

        $this->users->updatePassword($user->id, password_hash($input->password, PASSWORD_DEFAULT));
        $this->users->clearResetToken($user->id);
    }

    // Validates the current password, stores the pending password change, and sends the verification email. //
    public function requestPasswordChange(int $userId, string $currentPassword, string $newPassword, string $confirmPassword): void
    {
        $user = $this->requireExistingUser($userId);
        $this->validateCurrentPasswordForChange($user, $currentPassword);
        $validatedNewPassword = $this->validateNewPasswordForChange($user, $newPassword, $confirmPassword);
        [$token, $tokenHash, $expiresAt] = $this->createResetTokenData();
        $this->users->setPendingPasswordChange($user->id, password_hash($validatedNewPassword, PASSWORD_DEFAULT), $tokenHash, $expiresAt);
        $this->mail->sendPasswordChangeVerificationLink($user->email, $token);
    }

    // Verifies the pending password change token and applies the stored password hash. //
    public function verifyPasswordChange(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') {
            throw new ValidationException('Missing password change token');
        }

        $user = $this->users->findByPendingPasswordChangeToken($tokenValue);
        if (!$user) {
            throw new UnauthorizedException('Invalid or expired password change link');
        }

        $this->users->applyPendingPasswordChange($user->id);
    }

    // Changes one user's email address after confirming the new email and password. //
    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void
    {
        $newEmail = Validator::email($newEmail);
        $confirm  = Validator::normalizeEmail($confirm);
        $password = trim($password);

        if ($confirm === '' || $password === '') {
            throw new ValidationException('All fields are required');
        }

        if ($newEmail !== $confirm) {
            throw new ValidationException('Emails do not match');
        }

        $user = $this->users->findUserById($userId);
        if (!$user) {
            throw new NotFoundException('User not found');
        }

        if (Validator::normalizeEmail($user->email) === $newEmail) {
            throw new ValidationException('New email must be different from current email');
        }

        if (!password_verify($password, $user->password_hash)) {
            throw new UnauthorizedException('Incorrect password');
        }

        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $user->id) {
            throw new ConflictException('Email already exists. Please use another email.');
        }

        $user->email = $newEmail;
        $user->email_verified_at = null;

        $this->users->updateUser($user->id, $user);

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    // Converts one User model into the session array stored by the controller. //
    private function sessionUser(User $user): array
    {
        return [
            'id' => $user->id,
            'role' => $user->role,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
        ];
    }

    // Loads one existing user for account-security changes. //
    private function requireExistingUser(int $userId): User
    {
        $user = $userId > 0 ? $this->users->findUserById($userId) : null;
        if (!$user) {
            throw new NotFoundException('User not found');
        }

        return $user;
    }

    // Checks the submitted current password before a password change can continue. //
    private function validateCurrentPasswordForChange(User $user, string $currentPassword): void
    {
        $validatedCurrentPassword = trim($currentPassword);
        if ($validatedCurrentPassword === '') {
            throw new ValidationException('Current password is required');
        }

        if (!password_verify($validatedCurrentPassword, $user->password_hash)) {
            throw new UnauthorizedException('Current password is incorrect');
        }
    }

    // Validates the new password and makes sure it is not the same as the current password. //
    private function validateNewPasswordForChange(User $user, string $newPassword, string $confirmPassword): string
    {
        $validatedNewPassword = Validator::strongPassword(Validator::passwordConfirm($newPassword, $confirmPassword));

        if (password_verify($validatedNewPassword, $user->password_hash)) {
            throw new ValidationException('New password must be different from your current password');
        }

        return $validatedNewPassword;
    }

    // Creates the secure token data used by reset and password-change verification flows. //
    private function createResetTokenData(): array
    {
        $token = bin2hex(random_bytes(16));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        return [$token, $tokenHash, $expiresAt];
    }

    // Builds one new unverified visitor user from validated registration fields. //
    private function newUser(ValidatedRegistrationInput $input): User
    {
        return new User(
            0,
            UserRole::Visitor->value,
            $input->name,
            $input->username,
            $input->email,
            password_hash($input->password, PASSWORD_DEFAULT),
            $input->phone,
            $input->address,
            null,
            null,
            null,
            '',
            null,
            null,
            null
        );
    }

    // Generates and stores one secure email verification token. //
    private function createEmailVerifyToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);
        $exp   = date('Y-m-d H:i:s', time() + 60 * 60 * 24);

        $this->users->setEmailVerifyToken($userId, $hash, $exp);
        return $token;
    }

}

