<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Services\HomepageService;
use App\Services\IHomepageService;
use App\ViewModels\AdminViewModel;

final class AdminController extends Controller
{
    private IHomepageService $svc;

    public function __construct()
    {
        $this->svc = HomepageService::createDefault();
    }

    public function editHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $vm = AdminViewModel::forHomepageEdit($this->svc->get());
        $this->view('admin/homepage_edit', ['vm' => $vm]);
    }

    public function updateHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();
            $this->svc->update($_POST, $_FILES);
            $this->ok('/admin/homepage', 'Homepage updated successfully');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());

            $vm = AdminViewModel::forHomepageEdit($this->svc->get());
            $this->view('admin/homepage_edit', ['vm' => $vm]);
        }
    }

    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }
}
