<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Services\HomepageService;
use App\Services\IHomepageService;
use App\ViewModels\HomepageViewModel;

final class HomepageController extends Controller
{
    private IHomepageService $homepageService;

    public function __construct()
    {
        $this->homepageService = HomepageService::createDefault();
    }

    public function index(array $vars = []): void
    {
        $currentUser = $_SESSION['user'] ?? null;
        $homepageContent = $this->homepageService->get();

        $this->view('Home/Index', ['model' => new HomepageViewModel($currentUser, $homepageContent)]);
    }

    public function editHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $viewModel = HomepageViewModel::forHomepageEdit($this->homepageService->get());
        $this->view('admin/homepage_edit', ['vm' => $viewModel]);
    }

    public function updateHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();
            $this->homepageService->update($_POST, $_FILES);
            $this->ok('/admin/homepage', 'Homepage CMS updated successfully');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getMessage());

            $viewModel = HomepageViewModel::forHomepageEdit($this->homepageService->get());
            $this->view('admin/homepage_edit', ['vm' => $viewModel]);
        }
    }

    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }
}