<?php
namespace App\Services;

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

    public function __construct(IUserRepository $users, IMailService $mail)
    {
        $this->users = $users;
        $this->mail  = $mail;
    }

    public function login(string $email, string $pass): array
    {
        [$email, $pass] = $this->needLogin($email, $pass);

        $u = $this->users->findByEmail($email);
        if (!$u || !password_verify($pass, $u->password_hash)) {
            throw new \Exception("Invalid email or password");
        }

        // ✅ Block login unless verified
        if (($u->email_verified_at ?? null) === null) {
            throw new \Exception("Please verify your email before logging in.");
        }

        return $this->sessionUser($u);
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
        [$name, $email, $pass, $phone, $address] = $this->needRegister($name, $email, $pass, $confirm, $phone, $address);

        // Strong duplicate check (normalized)
        if ($this->users->findByEmail($email)) {
            throw new \Exception("Email already exists. Please login or use 'Forgot password'.");
        }

        try {
            // Create user as unverified (email_verified_at stays NULL)
            $id = $this->users->create($this->newUser($name, $email, $pass, $phone, $address));
        } catch (\PDOException $e) {
            
            // Ensures email uniqueness at DB level
            if (($e->getCode() ?? '') === '23000') {
                throw new \Exception("Email already exists. Please login or use 'Forgot password'.");
            }
            throw $e;
        }

        $u = $this->users->find($id);
        if (!$u) {
            throw new \Exception("Registration failed");
        }

        // Create verification token and send verification email
        $token = $this->createEmailVerifyToken($u->id);
        $this->mail->sendVerifyEmailLink($u->email, $token);
    }

    public function verifyEmail(string $token): void
    {
        $t = trim($token);
        if ($t === '') throw new \Exception('Missing verification token');

        $u = $this->users->findByEmailVerifyToken($t);
        if (!$u) throw new \Exception('Invalid or expired verification link');

        $this->users->markEmailVerified($u->id);
    }

    public function createResetToken(string $email): void
    {
        $email = $this->validEmail($email);

        $u = $this->users->findByEmail($email);
        if (!$u) return;

        [$tok, $hash, $exp] = $this->resetParts();
        $this->users->setResetToken($u->id, $hash, $exp);

        $this->mail->sendResetLink($u->email, $tok);
    }

    public function resetPassword(string $token, string $pass, string $confirm): void
    {
        [$token, $pass] = $this->needReset($token, $pass, $confirm);

        $u = $this->users->findByResetToken($token);
        if (!$u) throw new \Exception("Invalid or expired token");

        $this->users->updatePassword($u->id, password_hash($pass, PASSWORD_DEFAULT));
        $this->users->clearResetToken($u->id);
    }

    // --------------------------
    // Helpers
    // --------------------------

    private function sessionUser(User $u): array
    {
        return [
            'id'    => $u->id,
            'role'  => $u->role,
            'name'  => $u->name,
            'email' => $u->email
        ];
    }

    private function needLogin(string $email, string $pass): array
    {
        $e = $this->normalizeEmail($email);
        $p = trim($pass);
        if ($e === '' || $p === '') throw new \Exception("Email and password are required");
        return [$e, $p];
    }

    private function needRegister(string $name, string $email, string $pass, string $confirm, string $phone, string $address): array
    {
        $n  = trim($name);
        $p  = trim($pass);
        $c  = trim($confirm);
        $ph = trim($phone);
        $a  = trim($address);
        $e  = $this->validEmail($email);

        if ($n === '' || $p === '' || $c === '' || $ph === '' || $a === '') {
            throw new \Exception("All fields are required");
        }
        if ($p !== $c) throw new \Exception("Passwords do not match");
        $this->requireStrongPassword($p);

        return [$n, $e, $p, $ph, $a];
    }


    private function validEmail(string $email): string
    {
        $e = $this->normalizeEmail($email);
        if ($e === '' || !filter_var($e, FILTER_VALIDATE_EMAIL)) {
            throw new \Exception("Enter a valid email");
        }
        return $e;
    }

    private function normalizeEmail(string $email): string
    {
        // normalization: trim and lowercase
        return strtolower(trim($email));
    }

    private function resetParts(): array
    {
        $tok = bin2hex(random_bytes(16));
        return [$tok, hash('sha256', $tok), date('Y-m-d H:i:s', time() + 3600)];
    }

    private function needReset(string $token, string $pass, string $confirm): array
    {
        $t = trim($token);
        $p = trim($pass);
        $c = trim($confirm);

        if ($t === '' || $p === '' || $c === '') throw new \Exception("All fields are required");
        if ($p !== $c) throw new \Exception("Passwords do not match");
        $this->requireStrongPassword($p);

        return [$t, $p];
    }

    private function newUser(string $name, string $email, string $pass, string $phone, string $address): User
    {
        return new User(
            0,
            'visitor',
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

    private function createEmailVerifyToken(int $userId): string
    {
        $token = bin2hex(random_bytes(32));
        $hash  = hash('sha256', $token);
        $exp   = date('Y-m-d H:i:s', time() + 60 * 60 * 24); // 24 hours

        $this->users->setEmailVerifyToken($userId, $hash, $exp);
        return $token;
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

        $u = $this->users->find($userId);
        if (!$u) {
            throw new \Exception("User not found");
        }

        // prevent "change" to same email
        if ($this->normalizeEmail($u->email) === $newEmail) {
            throw new \Exception("New email must be different from current email");
        }

        // verify password
        if (!password_verify($password, $u->password_hash)) {
            throw new \Exception("Incorrect password");
        }

        // unique email check
        $existing = $this->users->findByEmail($newEmail);
        if ($existing && $existing->id !== $u->id) {
            throw new \Exception("Email already exists. Please use another email.");
        }

        // update email + require re-verification
        $u->email = $newEmail;
        $u->email_verified_at = null;

        // update user row
        $this->users->update($u->id, $u);

        // send new verification link
        $token = $this->createEmailVerifyToken($u->id);
        $this->mail->sendVerifyEmailLink($u->email, $token);
    }

    private function requireStrongPassword(string $p): void
    {
        if (strlen($p) < 8) {
            throw new \Exception("Password must be at least 8 characters");
        }

        if (!preg_match('/[A-Z]/', $p)) {
            throw new \Exception("Password must contain at least one uppercase letter (A–Z)");
        }

        if (!preg_match('/[a-z]/', $p)) {
            throw new \Exception("Password must contain at least one lowercase letter (a–z)");
        }

        if (!preg_match('/\d/', $p)) {
            throw new \Exception("Password must contain at least one number (0–9)");
        }

        if (!preg_match('/[^A-Za-z0-9]/', $p)) {
            throw new \Exception("Password must contain at least one symbol (e.g. ! @ # $)");
        }

        // prevent very common passwords
        $common = ['password', 'password1', '12345678', 'qwerty123', 'letmein', 'welcome1'];
        if (in_array(strtolower($p), $common, true)) {
            throw new \Exception("Please choose a less common password");
        }
    }
}