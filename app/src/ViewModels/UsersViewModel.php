<?php

namespace App\ViewModels;

use App\Models\User;

final class UsersViewModel
{
    public string $title = '';

    public ?User $user = null;

    /** @var User[] */
    public array $users = [];

    public string $role = 'visitor';
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';

    public function __construct(string $title = '')
    {
        $this->title = $title;
    }

    /** @param User[] $users */
    public static function forIndex(array $users): self
    {
        $vm = new self('Users');
        $vm->users = $users;
        return $vm;
    }

    public static function forCreate(): self
    {
        return new self('Create user');
    }

    public static function forEdit(User $u): self
    {
        $vm = new self('Edit user');
        $vm->user = $u;
        $vm->role = (string)($u->role ?? 'visitor');
        $vm->name = (string)($u->name ?? '');
        $vm->email = (string)($u->email ?? '');
        $vm->phone = (string)($u->phone ?? '');
        $vm->address = (string)($u->address ?? '');
        return $vm;
    }

    public static function forProfile(?User $u): self
    {
        $vm = new self('My profile');
        $vm->user = $u;

        if ($u) {
            $vm->role = (string)($u->role ?? '');
            $vm->name = (string)($u->name ?? '');
            $vm->email = (string)($u->email ?? '');
            $vm->phone = (string)($u->phone ?? '');
            $vm->address = (string)($u->address ?? '');
        }

        return $vm;
    }

    public function fillFromPost(array $post): void
    {
        $this->role = (string)($post['role'] ?? $this->role);
        $this->name = (string)($post['name'] ?? $this->name);
        $this->email = (string)($post['email'] ?? $this->email);
        $this->phone = (string)($post['phone'] ?? $this->phone);
        $this->address = (string)($post['address'] ?? $this->address);
    }
}