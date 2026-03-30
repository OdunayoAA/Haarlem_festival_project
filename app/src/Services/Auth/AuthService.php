<?php

namespace App\Services\Auth;

use App\Enum\UserRole;
use App\Exceptions\Auth\CurrentPasswordIncorrectException;
use App\Exceptions\Auth\CurrentPasswordRequiredException;
use App\Exceptions\Auth\EmailAlreadyExistsException;
use App\Exceptions\Auth\EmailMustBeDifferentException;
use App\Exceptions\Auth\EmailNotVerifiedException;
use App\Exceptions\Auth\EmailsDoNotMatchException;
use App\Exceptions\Auth\IncorrectPasswordException;
use App\Exceptions\Auth\InvalidEmailVerificationLinkException;
use App\Exceptions\Auth\InvalidLoginCredentialsException;
use App\Exceptions\Auth\InvalidPasswordChangeLinkException;
use App\Exceptions\Auth\InvalidPasswordResetTokenException;
use App\Exceptions\Auth\MissingEmailVerificationTokenException;
use App\Exceptions\Auth\MissingPasswordChangeTokenException;
use App\Exceptions\Auth\NewPasswordMatchesCurrentPasswordException;
use App\Exceptions\Auth\RegistrationFailedException;
use App\Exceptions\Auth\UserNotFoundException;
use App\Exceptions\Auth\UsernameAlreadyExistsException;
use App\Exceptions\Validation\RequiredFieldsMissingException;
use App\Framework\Validator;
use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\RegistrationCaptchaChallenge;
use App\Models\Auth\ValidatedRegistrationInput;
use App\Models\User\User;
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

    // Constructor initializes the AuthService with a user repository for database interactions and a mail service for sending emails.
    public function __construct(IUserRepository $users, IMailService $mail, IGoogleRecaptchaService $captcha)
    {
        $this->users = $users;
        $this->mail = $mail;
        $this->captcha = $captcha;
    }

    // Authenticates a user using either their email address or username.
    public function login(string $identifier, string $pass): array
    {
        $input = Validator::login($identifier, $pass);

        $user = $this->users->findByLoginIdentifier($input->identifier);
        if (!$user || !password_verify($input->password, $user->password_hash)) {
            throw new InvalidLoginCredentialsException();
        }

        if (($user->email_verified_at ?? null) === null) {
            throw new EmailNotVerifiedException();
        }

        return $this->sessionUser($user);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
    }

    // Creates a fresh registration captcha challenge for the public sign-up form.
    public function createRegistrationCaptcha(): RegistrationCaptchaChallenge
    {
        return $this->captcha->createChallenge();
    }

    //Register user: create user (unverified), send verify email.
     //If email or username exists => throw clear error.
    public function registerUser(RegisterUserInput $input, string $remoteIp = ''): void
    {
        $this->captcha->validateResponse($input->captchaResponse, $remoteIp);
        $validatedInput = Validator::registration($input);

        if ($this->users->findByEmail($validatedInput->email)) {
            throw new EmailAlreadyExistsException();
        }

        if ($this->users->findByUsername($validatedInput->username)) {
            throw new UsernameAlreadyExistsException();
        }

        try {
            $id = $this->users->create($this->newUser($validatedInput));
        } catch (\PDOException $exception) {
            if (($exception->getCode() ?? '') === '23000') {
                throw new EmailAlreadyExistsException('Email or username already exists. Please use another one.');
            }
            throw $exception;
        }

        $user = $this->users->find($id);
        if (!$user) {
            throw new RegistrationFailedException();
        }

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    public function verifyEmail(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') throw new MissingEmailVerificationTokenException();

        $user = $this->users->findByEmailVerifyToken($tokenValue);
        if (!$user) throw new InvalidEmailVerificationLinkException();

        $this->users->markEmailVerified($user->id);
    }

    public function createResetToken(string $email): void
    {
        $email = Validator::email($email);

        $user = $this->users->findByEmail($email);
        if (!$user) return;

        [$token, $tokenHash, $expiresAt] = $this->createResetTokenData();
        $this->users->setResetToken($user->id, $tokenHash, $expiresAt);

        $this->mail->sendResetLink($user->email, $token);
    }

    public function resetPassword(string $token, string $pass, string $confirm): void
    {
        $input = Validator::resetPassword($token, $pass, $confirm);

        $user = $this->users->findByResetToken($input->token);
        if (!$user) throw new InvalidPasswordResetTokenException();

        $this->users->updatePassword($user->id, password_hash($input->password, PASSWORD_DEFAULT));
        $this->users->clearResetToken($user->id);
    }

    // This method validates the current password, stores the pending password change, and sends the verification email.
    public function requestPasswordChange(int $userId, string $currentPassword, string $newPassword, string $confirmPassword): void
    {
        $user = $this->requireExistingUser($userId);
        $this->validateCurrentPasswordForChange($user, $currentPassword);
        $validatedNewPassword = $this->validateNewPasswordForChange($user, $newPassword, $confirmPassword);
        [$token, $tokenHash, $expiresAt] = $this->createResetTokenData();
        $this->users->setPendingPasswordChange($user->id, password_hash($validatedNewPassword, PASSWORD_DEFAULT), $tokenHash, $expiresAt);
        $this->mail->sendPasswordChangeVerificationLink($user->email, $token);
    }

    // This method verifies the pending password change token and applies the stored password hash.
    public function verifyPasswordChange(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') {
            throw new MissingPasswordChangeTokenException();
        }

        $user = $this->users->findByPendingPasswordChangeToken($tokenValue);
        if (!$user) {
            throw new InvalidPasswordChangeLinkException();
        }

        $this->users->applyPendingPasswordChange($user->id);
    }

    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void
    {
        $newEmail = Validator::email($newEmail);
        $confirm  = Validator::normalizeEmail($confirm);
        $password = trim($password);

        if ($confirm === '' || $password === '') {
            throw new RequiredFieldsMissingException();
        }

        if ($newEmail !== $confirm) {
            throw new EmailsDoNotMatchException();
        }

        $user = $this->users->find($userId);
        if (!$user) {
            throw new UserNotFoundException();
        }

        if (Validator::normalizeEmail($user->email) === $newEmail) {
            throw new EmailMustBeDifferentException();
        }

        if (!password_verify($password, $user->password_hash)) {
            throw new IncorrectPasswordException();
        }

        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $user->id) {
            throw new EmailAlreadyExistsException('Email already exists. Please use another email.');
        }

        $user->email = $newEmail;
        $user->email_verified_at = null;

        $this->users->update($user->id, $user);

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    // This method converts a User object(Model) into an array stored in the session.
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

    // This method loads one existing user for account-security changes.
    private function requireExistingUser(int $userId): User
    {
        $user = $userId > 0 ? $this->users->find($userId) : null;
        if (!$user) {
            throw new UserNotFoundException();
        }

        return $user;
    }

    // This method checks the submitted current password before a password change can continue.
    private function validateCurrentPasswordForChange(User $user, string $currentPassword): void
    {
        $validatedCurrentPassword = trim($currentPassword);
        if ($validatedCurrentPassword === '') {
            throw new CurrentPasswordRequiredException();
        }

        if (!password_verify($validatedCurrentPassword, $user->password_hash)) {
            throw new CurrentPasswordIncorrectException();
        }
    }

    // This method validates the new password and makes sure it is not the same as the current password.
    private function validateNewPasswordForChange(User $user, string $newPassword, string $confirmPassword): string
    {
        $validatedNewPassword = Validator::strongPassword(Validator::passwordConfirm($newPassword, $confirmPassword));

        if (password_verify($validatedNewPassword, $user->password_hash)) {
            throw new NewPasswordMatchesCurrentPasswordException();
        }

        return $validatedNewPassword;
    }

    // Creates a secure random token for password reset, hashes it for storage, and sets an expiration time.
    private function createResetTokenData(): array
    {
        $token = bin2hex(random_bytes(16));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        return [$token, $tokenHash, $expiresAt];
    }

    // Build a new unverified visitor user from validated registration fields.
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

    // This method generates a secure random token for email verification and stores it hashed.
    private function createEmailVerifyToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);
        $exp   = date('Y-m-d H:i:s', time() + 60 * 60 * 24);

        $this->users->setEmailVerifyToken($userId, $hash, $exp);
        return $token;
    }

}
