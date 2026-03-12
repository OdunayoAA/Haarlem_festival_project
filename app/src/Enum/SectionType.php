<?php

namespace App\Enum;

enum SectionType: string
{
    case Hero             = 'hero';
    case AboutUs          = 'about_us';
    case SessionsTiming   = 'sessions_timing';
    case Pricing          = 'pricing';
    case Chef             = 'chef';
    case Gallery          = 'gallery';
    case HeroBanner       = 'hero_banner';
    case AboutSection     = 'about_section';
    case HowItWorks       = 'how_it_works';
    case RestaurantCards  = 'restaurant_cards';
    case EventHero        = 'event_hero';
    case EventMeta        = 'event_meta';
    case EventDescription = 'event_description';
    case AlbumsHighlights = 'albums_highlights';
    case ArtistOverview   = 'artist_overview';
    case FestivalPasses   = 'festival_passes';
    case StoryCards       = 'story_cards';
}
