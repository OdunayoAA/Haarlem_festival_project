<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Models\Cms\CmsUploadedFile;
use App\Models\User\UserAdminFilter;
use App\Services\Auth\AuthService;
use App\Services\Auth\IAuthService;
use App\Services\User\IUserService;
use App\Services\User\UserService;
use App\ViewModels\Admin\UserAdminIndexViewModel;
use App\ViewModels\UsersViewModel;

final class UsersController extends Controller
{
    private IUserService $userService;
    private IAuthService $authService;

    public function __construct()
    {
        $this->userService = UserService::createDefault();
        $this->authService = AuthService::createDefault();
    }

    // Renders the logged-in user profile using the shared user service.
    public function dashboard(array $vars = []): void
    {
        $this->requireLogin();
        try {
            $user = $this->userService->find($this->currentUserId());
            $this->view('users/profile', ['model' => UsersViewModel::userProfile($user), 'csrfToken' => $this->csrfToken()]);
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $this->view('users/profile', ['model' => UsersViewModel::userProfile(null), 'csrfToken' => $this->csrfToken()]);
        }
    }

    // Sends the password reset email for the current logged-in user.
    public function sendPasswordResetLink(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $this->requireCsrfToken();
            $user = $this->userService->find($this->currentUserId());
            $this->authService->createResetToken($user->email);
            $this->ok('/profile', 'A password reset link has been sent to your email address.');
        } catch (\Exception $exception) {
            $this->fail('/profile', $exception->getMessage());
        }
    }

    // Uploads a new profile image for the current logged-in user.
    public function updateProfileImage(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $this->requireCsrfToken();
            $uploadedFile = CmsUploadedFile::fromArray($_FILES['profile_image'] ?? null);
            $this->userService->updateProfileImage($this->currentUserId(), $uploadedFile);
            $this->ok('/profile', 'Profile image updated.');
        } catch (\Exception $exception) {
            $this->fail('/profile', $exception->getMessage());
        }
    }

    // Renders the admin users page with search, filter, and sorting applied from the query string.
    public function index(array $vars = []): void
    {
        $this->admin();

        $filter = UserAdminFilter::fromQuery($_GET);
        $listing = $this->userService->getAdminListing($filter);

        $this->view('users/index', [
            'viewModel' => UserAdminIndexViewModel::fromListing($listing),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the create-user form for administrators.
    public function createForm(array $vars = []): void
    {
        $this->admin();
        $this->view('users/create', [
            'model' => UsersViewModel::createUser(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Processes the create-user form and shows business validation errors back on the form.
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

    // Renders the edit-user form for the selected admin-managed user.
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

    // Processes the edit-user form and redisplays the form when business validation fails.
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
            try {
                $user = $this->userService->find((int)($vars['id'] ?? 0));
                $viewModel = UsersViewModel::editUser($user);
                $viewModel->fillFromPost($_POST);
                $this->view('users/edit', ['model' => $viewModel, 'csrfToken' => $this->csrfToken()]);
            } catch (\Exception $innerException) {
                $this->fail('/users', $innerException->getMessage());
            }
        }
    }

    // Deletes the selected user after CSRF validation and service-layer checks.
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

    // Ensures that only administrators can access the CMS user management actions.
    private function admin(): void
    {
        $this->requireRole(UserRole::Admin->value);
    }

    // Returns the current logged-in user id from the session for profile loading.
    private function currentUserId(): int
    {
        return (int)($_SESSION['user']['id'] ?? 0);
    }
}
