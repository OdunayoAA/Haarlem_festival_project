<?php

namespace App\Models\Admin\History;

final class HistoryLandingLocationsInput
{
    public function __construct(public readonly string $viewButtonLabel) {}
}
