<?php

namespace App\Services\Auth;

use App\Enum\UserRole;
use App\Framework\Validator;
use App\Models\Auth\RegisterUserInput;
use App\Models\Auth\RegistrationCaptchaChallenge;
use App\Models\User\User;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Services\Mail\IMailService;
use App\Services\Mail\MailService;

final class AuthService implements IAuthService
{
    private const REGISTRATION_CAPTCHA_SESSION_KEY = 'registration_captcha_challenges';
    private const REGISTRATION_CAPTCHA_TTL_SECONDS = 600;

    private IUserRepository $users;
    private IMailService $mail;

    public static function createDefault(): self
    {
        return new self(new UserRepository(), MailService::createDefault());
    }

    // Constructor initializes the AuthService with a user repository for database interactions and a mail service for sending emails.
    public function __construct(IUserRepository $users, IMailService $mail)
    {
        $this->users = $users;
        $this->mail  = $mail;
    }

    // Authenticates a user using either their email address or username.
    public function login(string $identifier, string $pass): array
    {
        [$normalizedIdentifier, $password] = $this->validateLoginInput($identifier, $pass);

        $user = $this->users->findByLoginIdentifier($normalizedIdentifier);
        if (!$user || !password_verify($password, $user->password_hash)) {
            throw new \Exception('Invalid username/email or password');
        }

        if (($user->email_verified_at ?? null) === null) {
            throw new \Exception('Please verify your email before logging in.');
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
        $this->clearExpiredRegistrationCaptchas();

        [$question, $answer] = $this->createRegistrationCaptchaQuestion();
        $token = bin2hex(random_bytes(16));

        $_SESSION[self::REGISTRATION_CAPTCHA_SESSION_KEY][$token] = [
            'answer_hash' => hash('sha256', $answer),
            'expires_at' => time() + self::REGISTRATION_CAPTCHA_TTL_SECONDS,
        ];

        return new RegistrationCaptchaChallenge(
            question: $question,
            token: $token,
        );
    }

    //Register user: create user (unverified), send verify email.
    //If email or username exists => throw clear error.
    public function registerUser(RegisterUserInput $input): void
    {
        $this->validateRegistrationCaptcha($input->captchaToken, $input->captchaAnswer);

        [$trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue] = $this->validateRegistrationInput($input);

        if ($this->users->findByEmail($validatedEmail)) {
            throw new \Exception("Email already exists. Please login or use 'Forgot password'.");
        }

        if ($this->users->findByUsername($normalizedUsername)) {
            throw new \Exception('Username already exists. Please choose another username.');
        }

        try {
            $id = $this->users->create($this->newUser($trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue));
        } catch (\PDOException $exception) {
            if (($exception->getCode() ?? '') === '23000') {
                throw new \Exception('Email or username already exists. Please use another one.');
            }
            throw $exception;
        }

        $user = $this->users->find($id);
        if (!$user) {
            throw new \Exception('Registration failed');
        }

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    public function verifyEmail(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') throw new \Exception('Missing verification token');

        $user = $this->users->findByEmailVerifyToken($tokenValue);
        if (!$user) throw new \Exception('Invalid or expired verification link');

        $this->users->markEmailVerified($user->id);
    }

    public function createResetToken(string $email): void
    {
        $email = $this->validEmail($email);

        $user = $this->users->findByEmail($email);
        if (!$user) return;

        [$token, $tokenHash, $expiresAt] = $this->createResetTokenData();
        $this->users->setResetToken($user->id, $tokenHash, $expiresAt);

        $this->mail->sendResetLink($user->email, $token);
    }

    public function resetPassword(string $token, string $pass, string $confirm): void
    {
        [$token, $pass] = $this->validateResetInput($token, $pass, $confirm);

        $user = $this->users->findByResetToken($token);
        if (!$user) throw new \Exception('Invalid or expired token');

        $this->users->updatePassword($user->id, password_hash($pass, PASSWORD_DEFAULT));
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
            throw new \Exception('Missing password change token');
        }

        $user = $this->users->findByPendingPasswordChangeToken($tokenValue);
        if (!$user) {
            throw new \Exception('Invalid or expired password change link');
        }

        $this->users->applyPendingPasswordChange($user->id);
    }

    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void
    {
        $newEmail = $this->validEmail($newEmail);
        $confirm  = $this->normalizeEmail($confirm);
        $password = trim($password);

        if ($confirm === '' || $password === '') {
            throw new \Exception('All fields are required');
        }

        if ($newEmail !== $confirm) {
            throw new \Exception('Emails do not match');
        }

        $user = $this->users->find($userId);
        if (!$user) {
            throw new \Exception('User not found');
        }

        if ($this->normalizeEmail($user->email) === $newEmail) {
            throw new \Exception('New email must be different from current email');
        }

        if (!password_verify($password, $user->password_hash)) {
            throw new \Exception('Incorrect password');
        }

        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $user->id) {
            throw new \Exception('Email already exists. Please use another email.');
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

    // Validates login input and normalizes the shared username-or-email identifier.
    private function validateLoginInput(string $identifier, string $pass): array
    {
        $normalizedIdentifier = strtolower(trim($identifier));
        $password = trim($pass);
        if ($normalizedIdentifier === '' || $password === '') throw new \Exception('Username/email and password are required');
        return [$normalizedIdentifier, $password];
    }

    // Validates registration input, ensures all fields are filled, and keeps username/email unique-friendly.
    private function validateRegistrationInput(RegisterUserInput $input): array
    {
        $trimmedName = trim($input->name);
        $normalizedUsername = Validator::username($input->username);
        $password = trim($input->password);
        $confirmPassword = trim($input->confirmPassword);
        $phoneNumber = trim($input->phone);
        $addressValue = trim($input->address);
        $validatedEmail = $this->validEmail($input->email);

        if ($trimmedName === '' || $password === '' || $confirmPassword === '' || $phoneNumber === '' || $addressValue === '') {
            throw new \Exception('All fields are required');
        }
        if ($password !== $confirmPassword) throw new \Exception('Passwords do not match');
        $this->requireStrongPassword($password);

        return [$trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue];
    }

    // This method loads one existing user for account-security changes.
    private function requireExistingUser(int $userId): User
    {
        $user = $userId > 0 ? $this->users->find($userId) : null;
        if (!$user) {
            throw new \Exception('User not found');
        }

        return $user;
    }

    // This method checks the submitted current password before a password change can continue.
    private function validateCurrentPasswordForChange(User $user, string $currentPassword): void
    {
        $validatedCurrentPassword = trim($currentPassword);
        if ($validatedCurrentPassword === '') {
            throw new \Exception('Current password is required');
        }

        if (!password_verify($validatedCurrentPassword, $user->password_hash)) {
            throw new \Exception('Current password is incorrect');
        }
    }

    // This method validates the new password and makes sure it is not the same as the current password.
    private function validateNewPasswordForChange(User $user, string $newPassword, string $confirmPassword): string
    {
        $validatedNewPassword = Validator::passwordConfirm($newPassword, $confirmPassword);
        $this->requireStrongPassword($validatedNewPassword);

        if (password_verify($validatedNewPassword, $user->password_hash)) {
            throw new \Exception('New password must be different from your current password');
        }

        return $validatedNewPassword;
    }

    // Validates the submitted registration captcha answer and consumes the challenge token.
    private function validateRegistrationCaptcha(string $token, string $answer): void
    {
        $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

        if (trim($recaptchaResponse) === '') {
            throw new \Exception('Please complete the reCAPTCHA verification.');
        }

        $config = require __DIR__ . '/../../../config/recaptcha.php';
        $secretKey = $config['secret_key'] ?? '';

        $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
        $response = file_get_contents($verifyUrl . '?' . http_build_query([
            'secret'   => $secretKey,
            'response' => $recaptchaResponse,
            'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ]));

        $result = json_decode($response, true);

        if (empty($result['success'])) {
            throw new \Exception('reCAPTCHA verification failed. Please try again.');
        }
    }

    // Removes expired captcha challenges from the current session store.
    private function clearExpiredRegistrationCaptchas(): void
    {
        $challenges = $_SESSION[self::REGISTRATION_CAPTCHA_SESSION_KEY] ?? [];
        if (!is_array($challenges)) {
            $_SESSION[self::REGISTRATION_CAPTCHA_SESSION_KEY] = [];
            return;
        }

        $activeChallenges = [];
        $now = time();

        foreach ($challenges as $token => $challenge) {
            if (is_array($challenge) && (int) ($challenge['expires_at'] ?? 0) >= $now) {
                $activeChallenges[$token] = $challenge;
            }
        }

        $_SESSION[self::REGISTRATION_CAPTCHA_SESSION_KEY] = $activeChallenges;
    }

    // Creates a simple arithmetic captcha question that can be solved without external services.
    private function createRegistrationCaptchaQuestion(): array
    {
        $left = random_int(1, 9);
        $right = random_int(1, 9);
        $useAddition = (bool) random_int(0, 1);

        if ($useAddition) {
            return ["What is {$left} + {$right}?", (string) ($left + $right)];
        }

        if ($right > $left) {
            [$left, $right] = [$right, $left];
        }

        return ["What is {$left} - {$right}?", (string) ($left - $right)];
    }

    // Validates email format and normalizes it for consistent storage and comparison.
    private function validEmail(string $email): string
    {
        $normalizedEmail = $this->normalizeEmail($email);
        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception('Enter a valid email');
        }
        return $normalizedEmail;
    }

    // Normalizes email by trimming whitespace and converting to lowercase.
    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // Creates a secure random token for password reset, hashes it for storage, and sets an expiration time.
    private function createResetTokenData(): array
    {
        $token = bin2hex(random_bytes(16));
        $tokenHash = hash('sha256', $token);
        $expiresAt = date('Y-m-d H:i:s', time() + 3600);

        return [$token, $tokenHash, $expiresAt];
    }

    // Validates reset password input, ensuring token and passwords are provided and compatible.
    private function validateResetInput(string $token, string $pass, string $confirm): array
    {
        $tokenValue = trim($token);
        $password = trim($pass);
        $confirmPassword = trim($confirm);

        if ($tokenValue === '' || $password === '' || $confirmPassword === '') throw new \Exception('All fields are required');
        if ($password !== $confirmPassword) throw new \Exception('Passwords do not match');
        $this->requireStrongPassword($password);

        return [$tokenValue, $password];
    }

    // Build a new unverified visitor user from registration fields.
    private function newUser(string $name, string $username, string $email, string $pass, string $phone, string $address): User
    {
        return new User(
            0,
            UserRole::Visitor->value,
            $name,
            $username,
            $email,
            password_hash($pass, PASSWORD_DEFAULT),
            $phone,
            $address,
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

    // This method checks if the provided password meets defined strength requirements.
    private function requireStrongPassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new \Exception('Password must be at least 8 characters');
        }

        if (!preg_match('/[A-Z]/', $password)) {
            throw new \Exception('Password must contain at least one uppercase letter (A-Z)');
        }

        if (!preg_match('/[a-z]/', $password)) {
            throw new \Exception('Password must contain at least one lowercase letter (a-z)');
        }

        if (!preg_match('/\d/', $password)) {
            throw new \Exception('Password must contain at least one number (0-9)');
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            throw new \Exception('Password must contain at least one symbol (e.g. ! @ # $)');
        }

        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($password), $common, true)) {
            throw new \Exception('Please choose a less common password');
        }
    }
}
