<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Services\Admin\Dashboard\AdminDashboardService;
use App\Services\Admin\Dashboard\IAdminDashboardService;
use App\ViewModels\Admin\CmsDashboardViewModel;

final class CmsDashboardController extends Controller
{
    public static function createDefault(): self
    {
        return new self(AdminDashboardService::createDefault());
    }

    public function __construct(private IAdminDashboardService $dashboardService) {}

    // Get: Loads the simple domain CMS dashboard. //
    public function showDashboard(array $vars = []): void
    {
        $this->requireAdmin();
        $this->view('admin/cms/dashboard', ['viewModel' => CmsDashboardViewModel::fromState($this->dashboardService->getState())]);
    }
}
