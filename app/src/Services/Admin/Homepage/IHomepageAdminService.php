<?php

namespace App\Services\Admin\Homepage;

use App\Models\Admin\Content\EditablePageState;

interface IHomepageAdminService
{
    // Get: Loads the homepage CMS state. //
    public function getPageState(): EditablePageState;

    // Post: Updates the homepage CMS state. //
    public function updatePage(array $post, array $files): EditablePageState;
}
