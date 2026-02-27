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

    // Initialize the homepage service used by this controller.
    public function __construct()
    {
        $this->homepageService = HomepageService::createDefault();
    }

    // Load homepage content and render the public homepage view.
    public function index(array $vars = []): void
    {
        $currentUser = $_SESSION['user'] ?? null;
        $homepageContent = $this->homepageService->get();

        $this->view('Home/Index', ['model' => new HomepageViewModel($currentUser, $homepageContent)]);
    }

    // Allow admins to open the homepage CMS edit screen.
    public function editHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $viewModel = HomepageViewModel::forHomepageEdit($this->homepageService->get());
        $this->view('admin/homepage_edit', ['vm' => $viewModel]);
    }

    // Save homepage CMS changes without exposing internal/system error details.
    public function updateHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();
            $this->homepageService->update($_POST, $_FILES);
            $this->ok('/admin/homepage', 'Homepage CMS updated successfully');
        }
        // catch validation and expected errors to provide user feedback (this includes validation errors from HomepageService)
        catch (\Exception $exception) {
            $this->error($exception->getMessage());

            $viewModel = HomepageViewModel::forHomepageEdit($this->homepageService->get());
            $this->view('admin/homepage_edit', ['vm' => $viewModel]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message
        catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->error('Something went wrong while updating the homepage. Please try again.');

            $viewModel = HomepageViewModel::forHomepageEdit($this->homepageService->get());
            $this->view('admin/homepage_edit', ['vm' => $viewModel]);
        }
    }

    // Verify CSRF token before processing admin form submissions.
    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }
}
