<?php

namespace App\Models\Page;

use App\Models\Event;

final class EventEntitySectionData
{
    public function __construct(public readonly Event $event) {}
}
