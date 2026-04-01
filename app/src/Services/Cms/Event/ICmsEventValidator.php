<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;

interface ICmsEventValidator
{
    public function validate(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors;
}
