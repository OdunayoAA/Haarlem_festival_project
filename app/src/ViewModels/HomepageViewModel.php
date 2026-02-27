<?php

namespace App\ViewModels;

use App\Enum\UserRole;
use App\Models\Homepage;
use App\Framework\Csrf;

final class HomepageViewModel
{
    public string $title = 'Haarlem Festival';
    public ?string $css  = '/css/homepage/index.css';
    public string $formAction = '/admin/homepage';

    // holds the current user's data (null if not logged in)
    /** @var array<string,mixed>|null */
    public ?array $user;

    // stores the user's role (admin, customer, etc.)
    public ?string $role;

    // main homepage action buttons, built based on user role
    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $primaryActions;

    // call-to-action buttons for homepage, based on user and role
    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $ctaActions;

    // image paths for homepage (only from database/CMS)
    public array $img = [];

    // homepage content loaded from the database
    public Homepage $home;

    // CSRF token for form security
    public string $csrf;

    // constructor: sets up homepage view model with user info and homepage data
    /** @param array<string,mixed>|null $user */
    public function __construct(?array $user, ?Homepage $home = null)
    {
        $this->user = $user;
        $this->role = $user['role'] ?? null;

        $this->primaryActions = $this->buildPrimaryActions($this->role);
        $this->ctaActions     = $this->buildCtaActions($this->user, $this->role);
        $this->img            = [];
        $this->home           = $home ?? new Homepage();
        $this->csrf           = Csrf::token();
    }

    // static factory for homepage edit CMS view
    public static function forHomepageEdit(Homepage $home, string $formAction = '/admin/homepage'): self
    {
        $vm = new self(null, $home);
        $vm->title = 'Homepage CMS';
        // Dedicated stylesheet for CMS editing ergonomics (section grouping/colors).
        $vm->css = '/css/homepage/homepage_edit.css';
        $vm->formAction = $formAction;
        return $vm;
    }

    /** @return array<int,array{href:string,label:string,class:string}> */
    // build the main homepage action buttons based on user role
    private function buildPrimaryActions(?string $role): array
    {
        if ($role === UserRole::Admin->value) {
            return [
                ['href' => '/users',   'label' => 'Manage users', 'class' => 'btn btn-primary btn-lg'],
                ['href' => '/profile', 'label' => 'My profile',   'class' => 'btn btn-outline-primary btn-lg'],
            ];
        }

        if ($role === UserRole::Customer->value) {
            return [
                ['href' => '/profile',     'label' => 'My profile',    'class' => 'btn btn-primary btn-lg'],
                ['href' => '/changeEmail', 'label' => 'Change email',  'class' => 'btn btn-outline-primary btn-lg'],
            ];
        }

        return [
            ['href' => '/login',    'label' => 'Login',          'class' => 'btn btn-primary btn-lg'],
            ['href' => '/register', 'label' => 'Create account', 'class' => 'btn btn-outline-primary btn-lg'],
        ];
    }

    /** @return array<int,array{href:string,label:string,class:string}> */
    // build call-to-action buttons for homepage based on user and role
    private function buildCtaActions(?array $user, ?string $role): array
    {
        if (!$user) {
            return [
                ['href' => '/register', 'label' => 'Create an account', 'class' => 'btn btn-primary'],
                ['href' => '/login',    'label' => 'Login',             'class' => 'btn btn-outline-primary'],
            ];
        }

        if ($role === UserRole::Admin->value) {
            return [
                ['href' => '/users',   'label' => 'Open admin panel', 'class' => 'btn btn-primary'],
                ['href' => '/profile', 'label' => 'My profile',       'class' => 'btn btn-outline-primary'],
            ];
        }

        return [
            ['href' => '/profile',     'label' => 'Go to profile', 'class' => 'btn btn-primary'],
            ['href' => '/changeEmail', 'label' => 'Change email',  'class' => 'btn btn-outline-primary'],
        ];
    }
}
