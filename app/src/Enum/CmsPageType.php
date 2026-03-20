<?php

namespace App\Enum;

enum CmsPageType: string
{
    case All = 'all';
    case Fixed = 'fixed';
    case Landing = 'landing';
    case EventDetail = 'event-detail';

    public function label(): string
    {
        return match ($this) {
            self::All => 'All page types',
            self::Fixed => 'Fixed pages',
            self::Landing => 'Landing pages',
            self::EventDetail => 'Event detail pages',
        };
    }
}
