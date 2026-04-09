<?php

namespace App\Models\Public\Page;

use App\Models\Database\Event\Event;

final class EventEntitySectionData
{
    public function __construct(public readonly Event $event) {}
}
