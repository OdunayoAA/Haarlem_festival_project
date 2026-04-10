<?php

namespace App\ViewModels;

use App\Enum\UserRole;
use App\Models\Database\User\User;
use App\Models\Database\User\UserProfileUpdateInput;

final class UsersViewModel
{
    public string $title = '';

    public ?User $user = null;

    /** @var User[] */
    public array $users = [];

    public string $role = UserRole::Visitor->value;
    public string $name = '';
    public string $username = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $profileImagePath = '';

    public function __construct(string $title = '')
    {
        $this->title = $title;
    }

    /** @param User[] $users */
    public static function userIndex(array $users): self
    {
        $viewModel = new self('Users');
        $viewModel->users = $users;
        return $viewModel;
    }

    public static function createUser(): self
    {
        return new self('Create user');
    }

    public static function editUser(User $user): self
    {
        $viewModel = new self('Edit user');
        return self::filledFromUser($viewModel, $user);
    }

    public static function userProfile(?User $user): self
    {
        $viewModel = new self('My profile');

        if ($user === null) {
            return $viewModel;
        }

        return self::filledFromUser($viewModel, $user);
    }

    public static function editProfile(User $user): self
    {
        $viewModel = new self('Edit profile');
        return self::filledFromUser($viewModel, $user);
    }

    public function fillFromPost(array $post): void
    {
        $this->role = (string) ($post['role'] ?? $this->role);
        $this->name = (string) ($post['name'] ?? $this->name);
        $this->username = (string) ($post['username'] ?? $this->username);
        $this->email = (string) ($post['email'] ?? $this->email);
        $this->phone = (string) ($post['phone'] ?? $this->phone);
        $this->address = (string) ($post['address'] ?? $this->address);
        $this->profileImagePath = (string) ($post['profile_image_path'] ?? $this->profileImagePath);
    }

    // This method fills the profile edit form fields from the shared typed profile input model. //
    public function fillFromProfileInput(UserProfileUpdateInput $input): void
    {
        $this->name = $input->name;
        $this->username = $input->username;
        $this->phone = (string) ($input->phone ?? '');
        $this->address = (string) ($input->address ?? '');
    }

    // This method fills a shared user viewmodel from one stored user model. //
    private static function filledFromUser(self $viewModel, User $user): self
    {
        $viewModel->user = $user;
        $viewModel->role = (string) ($user->role ?? UserRole::Visitor->value);
        $viewModel->name = (string) ($user->name ?? '');
        $viewModel->username = (string) ($user->username ?? '');
        $viewModel->email = (string) ($user->email ?? '');
        $viewModel->phone = (string) ($user->phone ?? '');
        $viewModel->address = (string) ($user->address ?? '');
        $viewModel->profileImagePath = (string) ($user->profile_image_path ?? '');
        return $viewModel;
    }
}
