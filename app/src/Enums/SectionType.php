<?php

namespace App\Enums;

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
    case Explore          = 'explore';
    case HowItWorks       = 'how_it_works';
    case RestaurantCards  = 'restaurant_cards';
    case EventCard        = 'event_card';
    case JazzCard         = 'jazz_card';
    case YummyCard        = 'yummy_card';
    case DanceCard        = 'dance_card';
    case StoriesCard      = 'stories_card';
    case HistoryCard      = 'history_card';
    case EventHero        = 'event_hero';
    case EventMeta        = 'event_meta';
    case EventDescription = 'event_description';
    case AlbumsHighlights = 'albums_highlights';
    case ArtistOverview   = 'artist_overview';
    case FestivalPasses   = 'festival_passes';
    case StoryCards       = 'story_cards';
}
