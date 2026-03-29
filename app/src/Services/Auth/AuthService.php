<?php

namespace App\Services\Auth;

use App\Enum\UserRole;
use App\Exceptions\UserFacingException;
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
    private const GOOGLE_RECAPTCHA_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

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
            throw new UserFacingException('Invalid username/email or password');
        }

        if (($user->email_verified_at ?? null) === null) {
            throw new UserFacingException('Please verify your email before logging in.');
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
        return new RegistrationCaptchaChallenge(
            siteKey: trim((string) getenv('GOOGLE_RECAPTCHA_SITE_KEY')),
        );
    }

    //Register user: create user (unverified), send verify email.
     //If email or username exists => throw clear error.
    public function registerUser(RegisterUserInput $input, string $remoteIp = ''): void
    {
        $this->validateRegistrationCaptcha($input->captchaResponse, $remoteIp);

        [$trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue] = $this->validateRegistrationInput($input);

        if ($this->users->findByEmail($validatedEmail)) {
            throw new UserFacingException("Email already exists. Please login or use 'Forgot password'.");
        }

        if ($this->users->findByUsername($normalizedUsername)) {
            throw new UserFacingException('Username already exists. Please choose another username.');
        }

        try {
            $id = $this->users->create($this->newUser($trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue));
        } catch (\PDOException $exception) {
            if (($exception->getCode() ?? '') === '23000') {
                throw new UserFacingException('Email or username already exists. Please use another one.');
            }
            throw $exception;
        }

        $user = $this->users->find($id);
        if (!$user) {
            throw new UserFacingException('Registration failed.');
        }

        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    public function verifyEmail(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') throw new UserFacingException('Missing verification token');

        $user = $this->users->findByEmailVerifyToken($tokenValue);
        if (!$user) throw new UserFacingException('Invalid or expired verification link');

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
        if (!$user) throw new UserFacingException('Invalid or expired token');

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
            throw new UserFacingException('Missing password change token');
        }

        $user = $this->users->findByPendingPasswordChangeToken($tokenValue);
        if (!$user) {
            throw new UserFacingException('Invalid or expired password change link');
        }

        $this->users->applyPendingPasswordChange($user->id);
    }

    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void
    {
        $newEmail = $this->validEmail($newEmail);
        $confirm  = $this->normalizeEmail($confirm);
        $password = trim($password);

        if ($confirm === '' || $password === '') {
            throw new UserFacingException('All fields are required');
        }

        if ($newEmail !== $confirm) {
            throw new UserFacingException('Emails do not match');
        }

        $user = $this->users->find($userId);
        if (!$user) {
            throw new UserFacingException('User not found');
        }

        if ($this->normalizeEmail($user->email) === $newEmail) {
            throw new UserFacingException('New email must be different from current email');
        }

        if (!password_verify($password, $user->password_hash)) {
            throw new UserFacingException('Incorrect password');
        }

        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $user->id) {
            throw new UserFacingException('Email already exists. Please use another email.');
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
        if ($normalizedIdentifier === '' || $password === '') throw new UserFacingException('Username/email and password are required');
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
            throw new UserFacingException('All fields are required');
        }
        if ($password !== $confirmPassword) throw new UserFacingException('Passwords do not match');
        $this->requireStrongPassword($password);

        return [$trimmedName, $normalizedUsername, $validatedEmail, $password, $phoneNumber, $addressValue];
    }

    // This method loads one existing user for account-security changes.
    private function requireExistingUser(int $userId): User
    {
        $user = $userId > 0 ? $this->users->find($userId) : null;
        if (!$user) {
            throw new UserFacingException('User not found');
        }

        return $user;
    }

    // This method checks the submitted current password before a password change can continue.
    private function validateCurrentPasswordForChange(User $user, string $currentPassword): void
    {
        $validatedCurrentPassword = trim($currentPassword);
        if ($validatedCurrentPassword === '') {
            throw new UserFacingException('Current password is required');
        }

        if (!password_verify($validatedCurrentPassword, $user->password_hash)) {
            throw new UserFacingException('Current password is incorrect');
        }
    }

    // This method validates the new password and makes sure it is not the same as the current password.
    private function validateNewPasswordForChange(User $user, string $newPassword, string $confirmPassword): string
    {
        $validatedNewPassword = Validator::passwordConfirm($newPassword, $confirmPassword);
        $this->requireStrongPassword($validatedNewPassword);

        if (password_verify($validatedNewPassword, $user->password_hash)) {
            throw new UserFacingException('New password must be different from your current password');
        }

        return $validatedNewPassword;
    }

    // Validates the submitted Google reCAPTCHA response with the configured secret key.
    private function validateRegistrationCaptcha(string $captchaResponse, string $remoteIp): void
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

    // Sends one Google reCAPTCHA verification request and returns whether the response is valid.
    private function verifyRegistrationCaptchaResponse(string $secretKey, string $responseToken, string $remoteIp): bool
    {
        $payload = [
            'secret' => $secretKey,
            'response' => $responseToken,
        ];

        if (trim($remoteIp) !== '') {
            $payload['remoteip'] = trim($remoteIp);
        }

        $response = $this->sendRegistrationCaptchaRequest($payload);

        return (bool) ($response['success'] ?? false);
    }

    // Sends the raw Google reCAPTCHA HTTP request with cURL and returns the decoded payload.
    private function sendRegistrationCaptchaRequest(array $payload): array
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => self::GOOGLE_RECAPTCHA_VERIFY_URL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
        ]);

        $body = curl_exec($curl);
        $curlError = curl_error($curl);
        $curl = null;

        if ($body === false || $curlError !== '') {
            throw new UserFacingException('Captcha verification is temporarily unavailable. Please try again later.');
        }

        $decoded = json_decode($body, true);

        if (!is_array($decoded)) {
            throw new UserFacingException('Captcha verification returned an invalid response.');
        }

        return $decoded;
    }

    // Validates email format and normalizes it for consistent storage and comparison.
    private function validEmail(string $email): string
    {
        $normalizedEmail = $this->normalizeEmail($email);
        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new UserFacingException('Enter a valid email');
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

        if ($tokenValue === '' || $password === '' || $confirmPassword === '') throw new UserFacingException('All fields are required');
        if ($password !== $confirmPassword) throw new UserFacingException('Passwords do not match');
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
            throw new UserFacingException('Password must be at least 8 characters');
        }

        if (!preg_match('/[A-Z]/', $password)) {
            throw new UserFacingException('Password must contain at least one uppercase letter (A-Z)');
        }

        if (!preg_match('/[a-z]/', $password)) {
            throw new UserFacingException('Password must contain at least one lowercase letter (a-z)');
        }

        if (!preg_match('/\d/', $password)) {
            throw new UserFacingException('Password must contain at least one number (0-9)');
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            throw new UserFacingException('Password must contain at least one symbol (e.g. ! @ # $)');
        }

        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($password), $common, true)) {
            throw new UserFacingException('Please choose a less common password');
        }
    }
}
