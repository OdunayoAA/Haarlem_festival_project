<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Mappers\HomepageRequestMapper;
use App\Services\Cms\HomepageCmsService;
use App\Services\Cms\IHomepageCmsService;
use App\Services\HomepageService;
use App\Services\ImageUploadService;
use App\Services\IHomepageService;
use App\ViewModels\HomepageViewModel;

final class HomepageController extends Controller
{
    private IHomepageService $homepageService;
    private IHomepageCmsService $homepageCmsService;
    private HomepageRequestMapper $homepageRequestMapper;

    // Initialize the homepage service used by this controller.
    public function __construct()
    {
        $this->homepageService = HomepageService::createDefault();
        $this->homepageCmsService = HomepageCmsService::createDefault();
        $this->homepageRequestMapper = new HomepageRequestMapper(new ImageUploadService());
    }

    // Load homepage content and render the public homepage view.
    public function index(array $vars = []): void
    {
        try {
            $currentUser = $_SESSION['user'] ?? null;
            $homepagePage = $this->homepageService->getPage();
            $homepageSections = $this->homepageService->getSections();

            $this->view('Home/Index', ['model' => new HomepageViewModel($currentUser, $homepagePage, $homepageSections)]);
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            http_response_code(500);
            $ViewBag = ['error' => $exception->getMessage()];
            require __DIR__ . '/../Views/shared/error.php';
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            http_response_code(500);
            $ViewBag = ['error' => 'Something went wrong while loading the homepage.'];
            require __DIR__ . '/../Views/shared/error.php';
        }
    }

    // Allow admins to open the homepage CMS edit screen.
    public function editHomepage(array $vars = []): void
    {
        try {
            $this->requireRole(UserRole::Admin->value);

            $viewModel = HomepageViewModel::forHomepageEdit(
                $this->homepageService->getPage(),
                $this->homepageService->getSections()
            );
            $this->view('admin/homepage_edit', ['vm' => $viewModel]);
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());
            http_response_code(500);
            $ViewBag = ['error' => $exception->getMessage()];
            require __DIR__ . '/../Views/shared/error.php';
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            http_response_code(500);
            $ViewBag = ['error' => 'Something went wrong while loading the homepage CMS.'];
            require __DIR__ . '/../Views/shared/error.php';
        }
    }

    // Save homepage CMS changes without exposing internal/system error details.
    public function updateHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();
            $existingSections = $this->homepageService->getSections();
            $data = $this->homepageRequestMapper->map($_POST, $_FILES, $existingSections);
            $this->homepageCmsService->update($data);
            $this->ok('/admin/homepage', 'Homepage CMS updated successfully');
        }
        // catch validation and expected errors to provide user feedback (this includes validation errors from HomepageService)
        catch (\Exception $exception) {
            $this->error($exception->getMessage());

            $viewModel = HomepageViewModel::forHomepageEdit(
                $this->homepageService->getPage(),
                $this->homepageService->getSections()
            );
            $this->view('admin/homepage_edit', ['vm' => $viewModel]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message
        catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->error('Something went wrong while updating the homepage. Please try again.');

            $viewModel = HomepageViewModel::forHomepageEdit(
                $this->homepageService->getPage(),
                $this->homepageService->getSections()
            );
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
