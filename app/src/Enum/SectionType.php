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
    case About            = 'about';
    case Explore          = 'explore';
    case ExploreTileA     = 'explore_tile_a';
    case ExploreTileB     = 'explore_tile_b';
    case ExploreTileC     = 'explore_tile_c';
    case ExploreTileD     = 'explore_tile_d';
    case HowItWorks       = 'how_it_works';
    case RestaurantCards  = 'restaurant_cards';
    case EventCard        = 'event_card';
    case JazzCard         = 'jazz_card';
    case YummyCard        = 'yummy_card';
    case DanceCard        = 'dance_card';
    case StoriesCard      = 'stories_card';
    case Stories          = 'stories';
    case HistoryCard      = 'history_card';
    case HistoryCards     = 'history_cards';
    case History          = 'history';
    case Stats            = 'stats';
    case EventHero        = 'event_hero';
    case EventMeta        = 'event_meta';
    case EventDescription = 'event_description';
    case AlbumsHighlights = 'albums_highlights';
    case ArtistOverview   = 'artist_overview';
    case FestivalPasses   = 'festival_passes';
    case StoryCards       = 'story_cards';

    case ArtistsSection   = 'artists_section';
    case ProgramSection   = 'program_section';
    case PassesSection    = 'passes_section';

    case ArtistHero = 'artist_hero';
    case ArtistTracks = 'artist_tracks';
    case ArtistCareer = 'artist_career';
    case ArtistSchedule = 'artist_schedule';
    case ArtistGallery = 'artist_gallery';
    case ArtistPlatforms = 'artist_platforms';
}