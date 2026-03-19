<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Services\User\IUserService;
use App\Services\User\UserService;
use App\ViewModels\UsersViewModel;

final class UsersController extends Controller
{
    private IUserService $userService;

    public function __construct()
    {
        $this->userService = UserService::createDefault();
    }

    // User dashboard/profile page
    public function dashboard(array $vars = []): void
    {
        $this->requireLogin();
        try {
            $user = $this->userService->find($this->currentUserId());
            $this->view('users/profile', ['model' => UsersViewModel::userProfile($user)]);
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->view('users/profile', ['model' => UsersViewModel::userProfile(null)]);
        }
    }

    // Users GET method i,e Admin user management page
    public function index(array $vars = []): void
    {
        $this->admin();
        $users = $this->userService->all();
        $this->view('users/index', [
            'model' => UsersViewModel::userIndex($users),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Create user GET method that renders the create user form view for admin
    public function createForm(array $vars = []): void
    {
        // Only admin can access the create user form
        $this->admin();
        $this->view('users/create', [
            'model' => UsersViewModel::createUser(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Create user POST method that processes the create user form submission, validates input through the UserService, creates the user, and provides user feedback on success or failure.
    public function create(array $vars = []): void
    {
        $this->admin();
        try {
            $this->requireCsrfToken();
            $this->userService->create($_POST);
            $this->ok('/users', 'User created');
        }
        catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $viewModel = UsersViewModel::createUser();
            $viewModel->fillFromPost($_POST);
            $this->view('users/create', ['model' => $viewModel, 'csrfToken' => $this->csrfToken()]);
        }
    }

    public function editForm(array $vars = []): void
    {
        $this->admin();
        try {
            $user = $this->userService->find((int)($vars['id'] ?? 0));
            $this->view('users/edit', [
                'model' => UsersViewModel::editUser($user),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (\Exception $exception) {
            $this->fail('/users', $exception->getMessage());
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();
        try {
            $this->requireCsrfToken();
            $this->userService->update((int)($vars['id'] ?? 0), $_POST);
            $this->ok('/users', 'User updated');
        }
        catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->editForm($vars);
        }
    }

    public function delete(array $vars = []): void
    {
        $this->admin();
        try {
            $this->requireCsrfToken();
            $this->userService->delete((int)($vars['id'] ?? 0));
            $this->ok('/users', 'User deleted');
        } catch (\Exception $exception) {
            $this->fail('/users', $exception->getMessage());
        }
    }

    //calls framework/controller method requireRole to check if the current user has the admin role, and if not, it will throw an exception and prevent access to the admin-only functionality
    private function admin(): void
    {
        $this->requireRole(UserRole::Admin->value);
    }

    // helper method to get the current logged in user's ID from the session, which is used for fetching the user's profile and ensuring that users can only access their own profile information.
    private function currentUserId(): int
    {
        return (int)($_SESSION['user']['id'] ?? 0);
    }
}
