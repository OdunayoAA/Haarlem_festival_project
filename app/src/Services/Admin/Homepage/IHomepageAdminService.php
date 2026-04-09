<?php

namespace App\Services\Admin\Homepage;

use App\Models\Admin\Homepage\HomepageLandingPageState;

interface IHomepageAdminService
{
    // Get: Loads the homepage landing page state. //
    public function getLandingPageState(): HomepageLandingPageState;

    // Post: Updates the homepage landing page state. //
    public function updateLandingPage(array $post, array $files): HomepageLandingPageState;
}
