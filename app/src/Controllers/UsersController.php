<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Models\Cms\CmsUploadedFile;
use App\Models\User\UserAdminFilter;
use App\Models\User\UserProfileUpdateInput;
use App\Services\User\IUserService;
use App\Services\User\UserService;
use App\ViewModels\Admin\UserAdminIndexViewModel;
use App\ViewModels\UsersViewModel;

final class UsersController extends Controller
{
    private IUserService $userService;

    public function __construct()
    {
        $this->userService = UserService::createDefault();
    }

    // This method renders the logged-in user profile using the shared user service.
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

    // This method renders the editable profile-details form for the current logged-in user.
    public function editProfileForm(array $vars = []): void
    {
        $this->requireLogin();

        try {
            $user = $this->userService->find($this->currentUserId());
            $this->view('users/profile_edit', ['model' => UsersViewModel::editProfile($user), 'csrfToken' => $this->csrfToken()]);
        } catch (\Exception $exception) {
            $this->fail('/profile', $exception->getMessage());
        }
    }

    // This method saves the current user's editable profile details and redisplays the form on business errors.
    public function updateProfile(array $vars = []): void
    {
        $this->requireLogin();
        $input = UserProfileUpdateInput::fromPost($_POST);

        try {
            $this->requireCsrfToken();
            $this->userService->updateProfileDetails($this->currentUserId(), $input);
            $this->ok('/profile', 'Profile details updated.');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());

            try {
                $viewModel = UsersViewModel::editProfile($this->userService->find($this->currentUserId()));
                $viewModel->fillFromProfileInput($input);
                $this->view('users/profile_edit', ['model' => $viewModel, 'csrfToken' => $this->csrfToken()]);
            } catch (\Exception $innerException) {
                $this->fail('/profile', $innerException->getMessage());
            }
        }
    }

    // This method uploads a new profile image for the current logged-in user.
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

    // This method renders the admin users page with search, filter, and sorting applied from the query string.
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

    // This method renders the create-user form for administrators.
    public function createForm(array $vars = []): void
    {
        $this->admin();
        $this->view('users/create', [
            'model' => UsersViewModel::createUser(),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // This method processes the create-user form and shows business validation errors back on the form.
    public function create(array $vars = []): void
    {
        $this->admin();

        try {
            $this->requireCsrfToken();
            $this->userService->create($_POST);
            $this->ok('/users', 'User created');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            $viewModel = UsersViewModel::createUser();
            $viewModel->fillFromPost($_POST);
            $this->view('users/create', ['model' => $viewModel, 'csrfToken' => $this->csrfToken()]);
        }
    }

    // This method renders the edit-user form for the selected admin-managed user.
    public function editForm(array $vars = []): void
    {
        $this->admin();

        try {
            $user = $this->userService->find((int) ($vars['id'] ?? 0));
            $this->view('users/edit', [
                'model' => UsersViewModel::editUser($user),
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (\Exception $exception) {
            $this->fail('/users', $exception->getMessage());
        }
    }

    // This method processes the edit-user form and redisplays the form when business validation fails.
    public function update(array $vars = []): void
    {
        $this->admin();

        try {
            $this->requireCsrfToken();
            $this->userService->update((int) ($vars['id'] ?? 0), $_POST);
            $this->ok('/users', 'User updated');
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());

            try {
                $user = $this->userService->find((int) ($vars['id'] ?? 0));
                $viewModel = UsersViewModel::editUser($user);
                $viewModel->fillFromPost($_POST);
                $this->view('users/edit', ['model' => $viewModel, 'csrfToken' => $this->csrfToken()]);
            } catch (\Exception $innerException) {
                $this->fail('/users', $innerException->getMessage());
            }
        }
    }

    // This method deletes the selected user after CSRF validation and service-layer checks.
    public function delete(array $vars = []): void
    {
        $this->admin();

        try {
            $this->requireCsrfToken();
            $this->userService->delete((int) ($vars['id'] ?? 0));
            $this->ok('/users', 'User deleted');
        } catch (\Exception $exception) {
            $this->fail('/users', $exception->getMessage());
        }
    }

    // This method ensures that only administrators can access the CMS user management actions.
    private function admin(): void
    {
        $this->requireRole(UserRole::Admin->value);
    }

    // This method returns the current logged-in user id from the session for profile loading.
    private function currentUserId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }
}
