<?php

namespace App\Services;

use App\Enum\UserRole;
use App\Models\User;
use App\Repositories\IUserRepository;
use App\Repositories\UserRepository;

final class AuthService implements IAuthService
{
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

    public function login(string $email, string $pass): array
    {
        // this uses the private method validateLoginInput to validate and normalize email input to ensure consistent format and prevent invalid email input during login.
        [$email, $pass] = $this->validateLoginInput($email, $pass);

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($pass, $user->password_hash)) {
            throw new \Exception("Invalid email or password");
        }

        // Block login unless verified
        if (($user->email_verified_at ?? null) === null) {
            throw new \Exception("Please verify your email before logging in.");
        }

        return $this->sessionUser($user);
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
    }

    /**
     * Register user: create user (unverified), send verify email.
     * If email exists => throw clear error (do NOT send email).
     */
    public function registerUser(string $name, string $email, string $pass, string $confirm, string $phone, string $address): void
    {
        [$name, $email, $pass, $phone, $address] = $this->validateRegistrationInput($name, $email, $pass, $confirm, $phone, $address);

        // Duplicate check (normalized)
        if ($this->users->findByEmail($email)) {
            throw new \Exception("Email already exists. Please login or use 'Forgot password'.");
        }

        try {
            // Create user as unverified (email_verified_at stays NULL)
            $id = $this->users->create($this->newUser($name, $email, $pass, $phone, $address));
        } catch (\PDOException $exception) {

            // Ensures email uniqueness at DB level
            if (($exception->getCode() ?? '') === '23000') {
                throw new \Exception("Email already exists. Please login or use 'Forgot password'.");
            }
            throw $exception;
        }
        //Safety check before sending verification email, first fetch the user to ensure it was created successfully.
        $user = $this->users->find($id);
        if (!$user) {
            throw new \Exception("Registration failed");
        }

        // Create verification token and send verification email
        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    public function verifyEmail(string $token): void
    {
        $tokenValue = trim($token);
        if ($tokenValue === '') throw new \Exception('Missing verification token');

        //
        $user = $this->users->findByEmailVerifyToken($tokenValue);
        if (!$user) throw new \Exception('Invalid or expired verification link');

        $this->users->markEmailVerified($user->id);
    }

    public function createResetToken(string $email): void
    {
        // Validate and normalize email using the private validEmail method to ensure consistent format and prevent invalid email input.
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
        if (!$user) throw new \Exception("Invalid or expired token");

        $this->users->updatePassword($user->id, password_hash($pass, PASSWORD_DEFAULT));
        $this->users->clearResetToken($user->id);
    }


    public function changeEmail(int $userId, string $newEmail, string $confirm, string $password): void
    {
        $newEmail = $this->validEmail($newEmail);
        $confirm  = $this->normalizeEmail($confirm);
        $password = trim($password);

        if ($confirm === '' || $password === '') {
            throw new \Exception("All fields are required");
        }

        if ($newEmail !== $confirm) {
            throw new \Exception("Emails do not match");
        }

        $user = $this->users->find($userId);
        if (!$user) {
            throw new \Exception("User not found");
        }

        // prevent "change" to same email
        if ($this->normalizeEmail($user->email) === $newEmail) {
            throw new \Exception("New email must be different from current email");
        }

        // verify password
        if (!password_verify($password, $user->password_hash)) {
            throw new \Exception("Incorrect password");
        }

        // unique email check
        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $user->id) {
            throw new \Exception("Email already exists. Please use another email.");
        }

        // update email + require re-verification
        $user->email = $newEmail;
        $user->email_verified_at = null;

        // update user row
        $this->users->update($user->id, $user);

        // send new verification link
        $token = $this->createEmailVerifyToken($user->id);
        $this->mail->sendVerifyEmailLink($user->email, $token);
    }

    // --------------------------
    // Helpers
    // --------------------------

    // This method converts a User object(Model) into an array stored in the session.(stores only necessary info, not password hash or other sensitive data)
    private function sessionUser(User $user): array
    {
        return [
            'id'    => $user->id,
            'role'  => $user->role,
            'name'  => $user->name,
            'email' => $user->email
        ];
    }

    // Validates login input and normalizes email(clean data and ensure consistent format for login )
    private function validateLoginInput(string $email, string $pass): array
    {
        $normalizedEmail = $this->normalizeEmail($email);
        $password = trim($pass);
        if ($normalizedEmail === '' || $password === '') throw new \Exception("Email and password are required");
        return [$normalizedEmail, $password];
    }

    // Validates registration input, ensures all fields are filled, passwords match, and password strength requirements are met.
    private function validateRegistrationInput(string $name, string $email, string $pass, string $confirm, string $phone, string $address): array
    {
        $trimmedName = trim($name);
        $password = trim($pass);
        $confirmPassword = trim($confirm);
        $phoneNumber = trim($phone);
        $addressValue = trim($address);
        $validatedEmail = $this->validEmail($email);

        if ($trimmedName === '' || $password === '' || $confirmPassword === '' || $phoneNumber === '' || $addressValue === '') {
            throw new \Exception("All fields are required");
        }
        if ($password !== $confirmPassword) throw new \Exception("Passwords do not match");
        $this->requireStrongPassword($password);

        return [$trimmedName, $validatedEmail, $password, $phoneNumber, $addressValue];
    }


    // Validates email format and normalizes it for consistent storage and comparison.
    private function validEmail(string $email): string
    {
        $normalizedEmail = $this->normalizeEmail($email);
        if ($normalizedEmail === '' || !filter_var($normalizedEmail, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Enter a valid email");
        }
        return $normalizedEmail;
    }

    // Normalizes email by trimming whitespace and converting to lowercase to ensure consistent format for storage and comparison.
    private function normalizeEmail(string $email): string
    {
        // normalization: trim and lowercase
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

    // Validates reset password input, ensuring token and passwords are provided, passwords match, and meet strength requirements.
    private function validateResetInput(string $token, string $pass, string $confirm): array
    {
        $tokenValue = trim($token);
        $password = trim($pass);
        $confirmPassword = trim($confirm);

        if ($tokenValue === '' || $password === '' || $confirmPassword === '') throw new \Exception("All fields are required");
        if ($password !== $confirmPassword) throw new \Exception("Passwords do not match");
        $this->requireStrongPassword($password);

        return [$tokenValue, $password];
    }

    // This method creates a new User object with the provided registration details, setting the role to 'enum Customer' and leaving email verification fields null.
    private function newUser(string $name, string $email, string $pass, string $phone, string $address): User
    {
        return new User(
            0,
            UserRole::Customer->value,
            $name,
            $email,
            password_hash($pass, PASSWORD_DEFAULT),
            $phone,
            $address,
            null,
            null,
            ''
        );
    }

    // This method generates a secure random token for email verification, hashes it for storage, sets an expiration time, and updates the user's record with the token details.
    private function createEmailVerifyToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);
        $exp   = date('Y-m-d H:i:s', time() + 60 * 60 * 24); // 24 hours

        $this->users->setEmailVerifyToken($userId, $hash, $exp);
        return $token;
    }


    // This method checks if the provided password meets defined strength requirements, including length, character variety, and common password prevention.
    private function requireStrongPassword(string $password): void
    {
        if (strlen($password) < 8) {
            throw new \Exception("Password must be at least 8 characters");
        }

        if (!preg_match('/[A-Z]/', $password)) {
            throw new \Exception("Password must contain at least one uppercase letter (A–Z)");
        }

        if (!preg_match('/[a-z]/', $password)) {
            throw new \Exception("Password must contain at least one lowercase letter (a–z)");
        }

        if (!preg_match('/\d/', $password)) {
            throw new \Exception("Password must contain at least one number (0–9)");
        }

        if (!preg_match('/[^A-Za-z0-9]/', $password)) {
            throw new \Exception("Password must contain at least one symbol (e.g. ! @ # $)");
        }

        // prevent very common passwords
        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($password), $common, true)) {
            throw new \Exception("Please choose a less common password");
        }
    }
}