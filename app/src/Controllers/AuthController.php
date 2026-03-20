<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Models\Auth\RegisterUserInput;
use App\Services\Auth\AuthService;
use App\Services\Auth\IAuthService;
use App\ViewModels\AuthViewModel;

final class AuthController extends Controller
{
    private IAuthService $authService;

    public function __construct()
    {
        $this->authService = AuthService::createDefault();
    }

    // Login GET method that renders the login form view.
    public function showLogin(array $vars = []): void
    {
        $this->view('auth/login', ['model' => AuthViewModel::login()]);
    }

    // Login POST method that processes the username-or-email login submission.
    public function login(array $vars = []): void
    {
        try {
            $sessionUser = $this->authService->login($_POST['identifier'] ?? '', $_POST['password'] ?? '');

            session_regenerate_id(true);
            $_SESSION['user'] = $sessionUser;

            $userRole = UserRole::tryFrom((string)($sessionUser['role'] ?? UserRole::Visitor->value));
            if ($userRole === UserRole::Admin) {
                $this->ok('/users', 'Logged in');
                return;
            }
            $this->ok('/profile', 'Logged in');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/login', ['model' => AuthViewModel::login($_POST)]);
        }
    }

    public function logout(array $vars = []): void
    {
        $this->authService->logout();
        $this->ok('/login', 'Logged out');
    }

    // GET /register - renders the registration form view with a fresh captcha challenge.
    public function registerForm(array $vars = []): void
    {
        $captcha = $this->authService->createRegistrationCaptcha();
        $this->view('auth/register', ['model' => AuthViewModel::register([], $captcha)]);
    }

    // POST /register - processes registration, validates captcha, and sends verification email.
    public function register(array $vars = []): void
    {
        $input = RegisterUserInput::fromPost($_POST);

        try {
            $this->authService->registerUser($input);
            $this->ok('/login', 'Account created. Please check your email to verify before logging in.');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $captcha = $this->authService->createRegistrationCaptcha();
            $this->view('auth/register', ['model' => AuthViewModel::register($input->toOldInput(), $captcha)]);
        }
    }

    // This method handles email verification using the verification token from the request.
    public function verifyEmail(array $vars = []): void
    {
        try {
            $token = (string)($_GET['token'] ?? '');
            $this->authService->verifyEmail($token);
            $this->ok('/login', 'Email verified. You can now login.');
        } catch (\Exception $exception) {
            $this->fail('/login', $exception->getMessage());
        }
    }

    // Forgot password GET method that renders the forgot password form view.
    public function forgetPasswordForm(array $vars = []): void
    {
        $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword()]);
    }

    // Forgot password POST method that starts the password reset flow.
    public function forgetPassword(array $vars = []): void
    {
        try {
            $this->authService->createResetToken($_POST['email'] ?? '');
            $this->ok('/login', 'If that email exists, we sent a reset link.');
        }
        catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword($_POST)]);
        }
    }

    // Reset password GET method that renders the reset password form view with the token.
    public function resetPasswordForm(array $vars = []): void
    {
        $token = (string)($_GET['token'] ?? '');
        $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
    }

    // Reset password POST method that validates the token and new password through the AuthService.
    public function resetPassword(array $vars = []): void
    {
        try {
            $this->authService->resetPassword(
                $_POST['token'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? ''
            );
            $this->ok('/login', 'Password updated');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $token = (string)($_POST['token'] ?? '');
            $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
        }
    }

    // Change email GET method that renders the change email form view.
    public function changeEmailForm(array $vars = []): void
    {
        $this->requireLogin();
        $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail()]);
    }

    // Change email POST method that updates email and forces reverification.
    public function changeEmail(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $userId = (int)($_SESSION['user']['id'] ?? 0);

            $this->authService->changeEmail(
                $userId,
                $_POST['email'] ?? '',
                $_POST['confirm'] ?? '',
                $_POST['password'] ?? ''
            );

            $this->authService->logout();
            $this->ok('/login', 'Email updated. Please check your inbox to verify your new email before logging in.');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail($_POST)]);
        }
    }
}
