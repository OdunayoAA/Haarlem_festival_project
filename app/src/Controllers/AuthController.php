<?php
namespace App\Controllers;

use App\Framework\Controller;
use App\Services\AuthService;
use App\Services\IAuthService;
use App\ViewModels\AuthViewModel;

final class AuthController extends Controller
{
    private IAuthService $auth;

    public function __construct()
    {
        $this->auth = AuthService::createDefault();
    }

    public function showLogin(array $vars = []): void
    {
        $this->view('auth/login', ['model' => AuthViewModel::login()]);
    }

    public function login(array $vars = []): void
    {
        try {
            $u = $this->auth->login($_POST['email'] ?? '', $_POST['password'] ?? '');

            session_regenerate_id(true);
            $_SESSION['user'] = $u;

            $r = (string)($u['role'] ?? 'visitor');
            if ($r === 'admin')   { $this->ok('/users', 'Logged in'); return; }
            $this->ok('/profile', 'Logged in');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->view('auth/login', ['model' => AuthViewModel::login($_POST)]);
        }
    }

    public function logout(array $vars = []): void
    {
        $this->auth->logout();
        $this->ok('/login', 'Logged out');
    }

    public function registerForm(array $vars = []): void
    {
        $this->view('auth/register', ['model' => AuthViewModel::register()]);
    }

    public function register(array $vars = []): void
    {
        try {
            $this->auth->registerUser(
                $_POST['name'] ?? '',
                $_POST['email'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? '',
                $_POST['phone'] ?? '',
                $_POST['address'] ?? ''
            );

            $this->ok('/login', 'Account created. Please check your email to verify before logging in.');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->view('auth/register', ['model' => AuthViewModel::register($_POST)]);
        }
    }

    // GET /verifyEmail?token=...
    public function verifyEmail(array $vars = []): void
    {
        try {
            $token = (string)($_GET['token'] ?? '');
            $this->auth->verifyEmail($token);
            $this->ok('/login', 'Email verified. You can now login.');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->ok('/login', '');
        }
    }

    public function forgetPasswordForm(array $vars = []): void
    {
        $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword()]);
    }

    public function forgetPassword(array $vars = []): void
    {
        try {
            $this->auth->createResetToken($_POST['email'] ?? '');
            $this->ok('/login', 'If that email exists, we sent a reset link.');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->view('auth/forgetPassword', ['model' => AuthViewModel::forgotPassword()]);
        }
    }

    public function resetPasswordForm(array $vars = []): void
    {
        $token = (string)($_GET['token'] ?? '');
        $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
    }

    public function resetPassword(array $vars = []): void
    {
        try {
            $this->auth->resetPassword(
                $_POST['token'] ?? '',
                $_POST['password'] ?? '',
                $_POST['confirm'] ?? ''
            );
            $this->ok('/login', 'Password updated');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $token = (string)($_POST['token'] ?? '');
            $this->view('auth/resetPassword', ['model' => AuthViewModel::resetPassword($token)]);
        }
    }

    public function changeEmailForm(array $vars = []): void
    {
        $this->requireLogin();
        $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail()]);
    }

    public function changeEmail(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $id = (int)($_SESSION['user']['id'] ?? 0);

            $this->auth->changeEmail(
                $id,
                $_POST['email'] ?? '',
                $_POST['confirm'] ?? '',
                $_POST['password'] ?? ''
            );

            // force user to verify new email before next login
            $this->auth->logout();
            $this->ok('/login', 'Email updated. Please check your inbox to verify your new email before logging in.');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->view('auth/changeEmail', ['model' => AuthViewModel::changeEmail($_POST)]);
        }
    }
}