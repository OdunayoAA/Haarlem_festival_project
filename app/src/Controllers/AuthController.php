<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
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

    //Login Get method that renders the login form view
    public function showLogin(array $vars = []): void
    {
        $this->view('auth/login', ['model' => AuthViewModel::login()]);
    }

    // Login POST method that processes the login form submission, authenticates the user, and redirects based on role or shows errors.
    public function login(array $vars = []): void
    {
        try {
            $sessionUser = $this->authService->login($_POST['email'] ?? '', $_POST['password'] ?? '');

            session_regenerate_id(true);
            $_SESSION['user'] = $sessionUser;

            $userRole = UserRole::tryFrom((string)($sessionUser['role'] ?? UserRole::Visitor->value));
            if ($userRole === UserRole::Admin) {
                $this->ok('/users', 'Logged in');
                return;
            }
            $this->ok('/profile', 'Logged in');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->view('auth/login', ['model' => AuthViewModel::login($_POST)]);
        } catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $this->view('auth/login', ['model' => AuthViewModel::login($_POST)]);
        }
    }

    public function logout(array $vars = []): void
    {
        $this->authService->logout();
        $this->ok('/login', 'Logged out');
    }

    // GET /register - renders the registration form view
    public function registerForm(array $vars = []): void
    {
        $this->view('auth/register', ['model' => AuthViewModel::register()]);
    }

    // POST /register - processes the registration form submission, creates a new user, sends verification email, and handles errors.
    public function register(array $vars = []): void
    {
        try {
            $this->authService->registerUser(
                $_POST['name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? '',
                $_POST['phone'] ?? '',
                $_POST['address'] ?? ''
            );

            $this->ok('/login', 'Account created. Please check your email to verify before logging in.');
        } // catch validation and expected errors to provide user feedback 
        catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->view('auth/register', ['model' => AuthViewModel::register($_POST)]);
        } // catch any unexpected errors to prevent information leakage and provide a generic error message 
        catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $this->view('auth/register', ['model' => AuthViewModel::register($_POST)]);
        }
    }

    // This method handles email verification by accepting a token from the query parameters, validating it through the AuthService, and providing user feedback on success or failure.
    public function verifyEmail(array $vars = []): void
    {
        try {
            $token = (string)($_GET['token'] ?? '');
            $this->authService->verifyEmail($token);
            $this->ok('/login', 'Email verified. You can now login.');
        } // catch validation and expected errors to provide user feedback 
        catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->ok('/login', '');
        } // catch any unexpected errors to prevent information leakage and provide a generic error message 
        catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $this->ok('/login', '');
        }
    }

    // Forgot password GET method that renders the forgot password form view
    public function forgetPasswordForm(array $vars = []): void
    {
        $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword()]);
    }

    // Forgot password POST method that processes the forgot password form submission, initiates the password reset process, and handles errors.
    public function forgetPassword(array $vars = []): void
    {
        try {
            $this->authService->createResetToken($_POST['email'] ?? '');
            $this->ok('/login', 'If that email exists, we sent a reset link.');
        }
        // catch validation and expected errors to provide user feedback 
        catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword($_POST)]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message 
        catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword($_POST)]);
        }
    }

    // Reset password GET method that renders the reset password form view with the token from the query parameters
    public function resetPasswordForm(array $vars = []): void
    {
        $token = (string)($_GET['token'] ?? '');
        $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
    }

    // Reset password POST method that processes the reset password form submission, validates the token and new password through the AuthService, and provides user feedback on success or failure.
    public function resetPassword(array $vars = []): void
    {
        try {
            $this->authService->resetPassword(
                $_POST['token'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? ''
            );
            $this->ok('/login', 'Password updated');
        }
        // catch validation and expected errors to provide user feedback(This includes invalid/expired token, password validation errors, etc. from the AuthService) 
        catch (\Exception $e) {
            $this->error($e->getMessage());
            $token = (string)($_POST['token'] ?? '');
            $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message 
        catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $token = (string)($_POST['token'] ?? '');
            $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
        }
    }

    // Change email GET method that renders the change email form view
    public function changeEmailForm(array $vars = []): void
    {
        $this->requireLogin();
        $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail()]);
    }

    // Change email POST method that processes the change email form submission, validates the new email and password through the AuthService, updates the email, logs out the user to require re-login with new email, and provides user feedback on success or failure.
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

            // force user to verify new email before next login
            $this->authService->logout();
            $this->ok('/login', 'Email updated. Please check your inbox to verify your new email before logging in.');
        }
        // catch validation and expected errors to provide user feedback(This includes invalid email format, email already in use, incorrect password, etc. from the AuthService) 
        catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail($_POST)]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message 
        catch (\Throwable $e) {
            error_log((string)$e);
            $this->error('Something went wrong. Please try again.');
            $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail($_POST)]);
        }
    }
}
