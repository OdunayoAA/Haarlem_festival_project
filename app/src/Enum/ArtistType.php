<?php

namespace App\Enum;

enum ArtistType: string
{
    case Artist = 'Artist';
    case Band = 'Band';
    case Collective = 'Collective';
    case DJ = 'DJ';
    case Podcast = 'Podcast';
    case Story = 'Story';

    /**
     * @return string[]
     */
    // Returns the artist type labels used by the Dance artist CMS dropdown.
    public static function values(): array
    {
        return array_map(
            static fn(self $artistType): string => $artistType->value,
            self::cases(),
        );
    }
}
