<?php

namespace App\ViewModels;

use App\Enum\UserRole;
use App\Framework\Csrf;
use App\Models\Homepage;

final class HomepageViewModel
{
    public string $title = 'Haarlem Festival';
    public ?string $css  = '/css/homepage/index.css';
    public string $formAction = '/admin/homepage';

    /** @var array<string,mixed>|null */
    public ?array $user;

    public ?string $role;

    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $primaryActions;

    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $ctaActions;

    /**
     * @var array<string,string>
     * Static fallback image paths used until CMS-uploaded images are available.
     */
    public array $img;

    public Homepage $home;
    public string $csrf;

    /** @param array<string,mixed>|null $user */
    public function __construct(?array $user, ?Homepage $home = null)
    {
        $this->user = $user;
        $this->role = $user['role'] ?? null;

        $this->primaryActions = $this->buildPrimaryActions($this->role);
        $this->ctaActions     = $this->buildCtaActions($this->user, $this->role);
        // Fallback-only image map; view prefers CMS image fields and falls back to these while uploads are not set.
        $this->img            = $this->buildImages();
        $this->home           = $home ?? new Homepage();
        $this->csrf           = Csrf::token();
    }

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

    private function assetImg(string $file): string
    {
        // Builds a static fallback media path (temporary default until upload-based CMS paths are configured).
        return '/assets/media/' . ltrim($file, '/');
    }

    /** @return array<string,string> */
    private function buildImages(): array
    {
        // Fallback placeholders used by the homepage view when matching CMS upload fields are empty.
        return [
            'hero'      => $this->assetImg('festival_hero.jpg'),
            'svc1'      => $this->assetImg('festival_music.jpg'),
            'svc2'      => $this->assetImg('festival_food.jpg'),
            'svc3'      => $this->assetImg('festival_art.jpg'),
            'svc4'      => $this->assetImg('festival_family.jpg'),
            'kids'      => $this->assetImg('festival_kids.jpg'),
            'testimony' => $this->assetImg('festival_crowd.jpg'),
            'team'      => $this->assetImg('festival_team.jpg'),
            'detail'    => $this->assetImg('festival_city.jpg'),
        ];
    }
}