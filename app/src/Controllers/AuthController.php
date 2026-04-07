<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Exceptions\Auth\AuthException;
use App\Framework\Controller;
use App\Exceptions\Validation\ValidationException;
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

    // This method renders the login form view.
    public function showLogin(array $vars = []): void
    {
        $this->view('auth/login', ['model' => AuthViewModel::login()]);
    }

    // This method processes the username-or-email login submission.
    public function login(array $vars = []): void
    {
        try {
            $sessionUser = $this->authService->login($_POST['identifier'] ?? '', $_POST['password'] ?? '');

            session_regenerate_id(true);
            $this->storeSessionUser($sessionUser);

            $userRole = UserRole::tryFrom((string) ($sessionUser['role'] ?? UserRole::Visitor->value));
            if ($userRole === UserRole::Admin) {
                $this->ok('/users', 'Logged in');
                return;
            }

            if ($userRole === UserRole::Employee) {
                $this->ok('/admin/tickets/scanner', 'Logged in');
                return;
            }

            $this->ok('/profile', 'Logged in');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/login', ['model' => AuthViewModel::login($_POST)]);
        }
    }

    // This method logs the current user out and sends them back to login.
    public function logout(array $vars = []): void
    {
        $this->authService->logout();
        $this->ok('/login', 'Logged out');
    }

    // This method renders the registration form view with a fresh captcha challenge.
    public function registerForm(array $vars = []): void
    {
        $captcha = $this->authService->createRegistrationCaptcha();
        $this->view('auth/register', ['model' => AuthViewModel::register([], $captcha)]);
    }

    // This method processes registration, validates captcha, and sends the verification email.
    public function register(array $vars = []): void
    {
        $input = RegisterUserInput::fromPost($_POST);

        try {
            $this->authService->registerUser($input, (string) ($_SERVER['REMOTE_ADDR'] ?? ''));
            $this->ok('/login', 'Account created. Please check your email to verify before logging in.');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $captcha = $this->authService->createRegistrationCaptcha();
            $this->view('auth/register', ['model' => AuthViewModel::register($input->toOldInput(), $captcha)]);
        }
    }

    // This method verifies the email token from the request and completes email verification.
    public function verifyEmail(array $vars = []): void
    {
        try {
            $token = (string) ($_GET['token'] ?? '');
            $this->authService->verifyEmail($token);
            $this->ok('/login', 'Email verified. You can now login.');
        } catch (AuthException|ValidationException $exception) {
            $this->fail('/login', $exception->getMessage());
        }
    }

    // This method renders the dedicated password change request page for the logged-in user.
    public function changePasswordForm(array $vars = []): void
    {
        $this->requireLogin();
        $this->view('auth/changePassword', [
            'model' => AuthViewModel::changePassword(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // This method validates the current password and requests an email-verified password change.
    public function changePassword(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $this->requireCsrfToken();
            $this->authService->requestPasswordChange(
                $this->sessionUserId(),
                (string) ($_POST['current_password'] ?? ''),
                (string) ($_POST['new_password'] ?? ''),
                (string) ($_POST['confirm_password'] ?? '')
            );
            $this->ok('/changePassword', 'Check your email to verify the password change.');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/changePassword', [
                'model' => AuthViewModel::changePassword($_POST),
                'csrfToken' => $this->csrfToken(),
            ]);
        }
    }

    // This method renders the forgot password form view.
    public function forgetPasswordForm(array $vars = []): void
    {
        $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword()]);
    }

    // This method starts the password reset flow for the provided email address.
    public function forgetPassword(array $vars = []): void
    {
        try {
            $this->authService->createResetToken($_POST['email'] ?? '');
            $this->ok('/login', 'If that email exists, we sent a reset link.');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword($_POST)]);
        }
    }

    // This method renders the reset password form view with the token from the query string.
    public function resetPasswordForm(array $vars = []): void
    {
        $token = (string) ($_GET['token'] ?? '');
        $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
    }

    // This method validates the reset token and updates the password through the auth service.
    public function resetPassword(array $vars = []): void
    {
        try {
            $this->authService->resetPassword(
                $_POST['token'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? ''
            );
            $this->ok('/login', 'Password updated');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $token = (string) ($_POST['token'] ?? '');
            $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
        }
    }

    // This method verifies a pending password change from the email link and then logs the user out.
    public function verifyPasswordChange(array $vars = []): void
    {
        try {
            $token = (string) ($_GET['token'] ?? '');
            $this->authService->verifyPasswordChange($token);
            $this->authService->logout();
            $this->ok('/login', 'Password changed. Please log in again.');
        } catch (AuthException|ValidationException $exception) {
            $this->fail('/login', $exception->getMessage());
        }
    }

    // This method renders the change email form view.
    public function changeEmailForm(array $vars = []): void
    {
        $this->requireLogin();
        $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail()]);
    }

    // This method updates the email and forces reverification before the next login.
    public function changeEmail(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $userId = $this->sessionUserId();

            $this->authService->changeEmail(
                $userId,
                $_POST['email'] ?? '',
                $_POST['confirm'] ?? '',
                $_POST['password'] ?? ''
            );

            $this->authService->logout();
            $this->ok('/login', 'Email updated. Please check your inbox to verify your new email before logging in.');
        } catch (AuthException|ValidationException $exception) {
            $this->error($exception->getMessage());
            $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail($_POST)]);
        }
    }
}
