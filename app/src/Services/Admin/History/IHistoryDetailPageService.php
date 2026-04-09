<?php

namespace App\Services\Admin\History;

use App\Models\Admin\History\HistoryDetailPageState;

interface IHistoryDetailPageService
{
    // Get: Loads one History detail page state. //
    public function getState(int $eventId): HistoryDetailPageState;

    // Post: Updates one History detail page state. //
    public function update(int $eventId, array $post, array $files): HistoryDetailPageState;
}
