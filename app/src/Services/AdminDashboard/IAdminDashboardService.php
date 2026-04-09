<?php

namespace App\Services\AdminDashboard;

use App\Models\AdminDashboard\AdminDashboardState;

interface IAdminDashboardService
{
    // Loads the simple CMS dashboard counts from the real DB-backed CMS rows. //
    public function getState(): AdminDashboardState;
}
