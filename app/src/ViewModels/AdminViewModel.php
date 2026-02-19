<?php

namespace App\ViewModels;

use App\Models\Homepage;
use App\Framework\Csrf;

final class AdminViewModel
{
    public string $title = 'Homepage CMS';
    public ?string $css = null;

    public Homepage $home;
    public string $csrf;

    public function __construct(Homepage $home, string $csrf = '')
    {
        $this->home = $home;
        $this->csrf = $csrf ?: Csrf::token();
    }

    public static function forHomepageEdit(Homepage $home): self
    {
        $vm = new self($home);
        $vm->title = 'Homepage CMS';
        $vm->css   = null;
        return $vm;
    }
}