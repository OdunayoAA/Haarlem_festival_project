<?php

namespace App\ViewModels;

use App\Enum\UserRole;
use App\Models\User\User;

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
        $vm = new self('Users');
        $vm->users = $users;
        return $vm;
    }

    public static function createUser(): self
    {
        return new self('Create user');
    }

    public static function editUser(User $user): self
    {
        $vm = new self('Edit user');
        $vm->user = $user;
        $vm->role = (string)($user->role ?? UserRole::Visitor->value);
        $vm->name = (string)($user->name ?? '');
        $vm->username = (string)($user->username ?? '');
        $vm->email = (string)($user->email ?? '');
        $vm->phone = (string)($user->phone ?? '');
        $vm->address = (string)($user->address ?? '');
        $vm->profileImagePath = (string)($user->profile_image_path ?? '');
        return $vm;
    }

    public static function userProfile(?User $user): self
    {
        $vm = new self('My profile');
        $vm->user = $user;

        if ($user) {
            $vm->role = (string)($user->role ?? '');
            $vm->name = (string)($user->name ?? '');
            $vm->username = (string)($user->username ?? '');
            $vm->email = (string)($user->email ?? '');
            $vm->phone = (string)($user->phone ?? '');
            $vm->address = (string)($user->address ?? '');
            $vm->profileImagePath = (string)($user->profile_image_path ?? '');
        }

        return $vm;
    }

    public function fillFromPost(array $post): void
    {
        $this->role = (string)($post['role'] ?? $this->role);
        $this->name = (string)($post['name'] ?? $this->name);
        $this->username = (string)($post['username'] ?? $this->username);
        $this->email = (string)($post['email'] ?? $this->email);
        $this->phone = (string)($post['phone'] ?? $this->phone);
        $this->address = (string)($post['address'] ?? $this->address);
        $this->profileImagePath = (string)($post['profile_image_path'] ?? $this->profileImagePath);
    }
}
