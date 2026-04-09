<?php

namespace App\Services\Admin\Yummy;

use App\Models\Admin\Yummy\YummyDetailPageState;

interface IYummyDetailPageService
{
    // Get: Loads one Yummy detail page state. //
    public function getState(int $eventId): YummyDetailPageState;

    // Post: Updates one Yummy detail page state. //
    public function update(int $eventId, array $post): YummyDetailPageState;
}
