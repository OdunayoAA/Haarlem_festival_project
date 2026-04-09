<?php

namespace App\Services\Admin\Dashboard;

use App\Models\Admin\Dashboard\AdminDashboardState;

interface IAdminDashboardService
{
    // Loads the simple CMS dashboard counts from the real DB-backed CMS rows. //
    public function getState(): AdminDashboardState;
}
