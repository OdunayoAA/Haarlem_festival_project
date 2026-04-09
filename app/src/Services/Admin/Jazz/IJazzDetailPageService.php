<?php

namespace App\Services\Admin\Jazz;

use App\Models\AdminJazz\JazzDetailPageState;

interface IJazzDetailPageService
{
    // Get: Loads one Jazz detail page state. //
    public function getState(int $eventId): JazzDetailPageState;

    // Post: Updates one Jazz detail page state. //
    public function update(int $eventId, array $post): JazzDetailPageState;
}
