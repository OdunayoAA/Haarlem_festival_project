<?php

namespace App\Enum;

enum SectionType: string
{
    case Hero = 'hero';
    case AboutUs = 'about_us';
    case SessionsTiming = 'sessions_timing';
    case Pricing = 'pricing';
    case Chef = 'chef';
    case Gallery = 'gallery';
    case HeroBanner = 'hero_banner';
    case AboutSection = 'about_section';
    case About = 'about';
    case Explore = 'explore';
    case ExploreTileA = 'explore_tile_a';
    case ExploreTileB = 'explore_tile_b';
    case ExploreTileC = 'explore_tile_c';
    case ExploreTileD = 'explore_tile_d';
    case HowItWorks = 'how_it_works';
    case RestaurantCards = 'restaurant_cards';
    case EventCard = 'event_card';
    case JazzCard = 'jazz_card';
    case YummyCard = 'yummy_card';
    case DanceCard = 'dance_card';
    case StoriesCard = 'stories_card';
    case Stories = 'stories';
    case HistoryCard = 'history_card';
    case HistoryCards = 'history_cards';
    case History = 'history';
    case Stats = 'stats';
    case Locations = 'locations';
    case Reservation = 'reservation';
    case EventHero = 'event_hero';
    case EventMeta = 'event_meta';
    case EventDescription = 'event_description';
    case AlbumsHighlights = 'albums_highlights';
    case ArtistOverview = 'artist_overview';
    case FestivalPasses = 'festival_passes';
    case StoryCards = 'story_cards';
    case StoryInfo = 'story_info';
    case StoryInfoPanels = 'story_info_panels';
    case StoryHighlights = 'story_highlights';
    case StoryMediaSchedule = 'story_media_schedule';
    case ArtistsSection = 'artists_section';
    case ProgramSection = 'program_section';
    case PassesSection = 'passes_section';
    case ArtistHero = 'artist_hero';
    case ArtistTracks = 'artist_tracks';
    case ArtistCareer = 'artist_career';
    case ArtistSchedule = 'artist_schedule';
    case ArtistGallery = 'artist_gallery';
    case ArtistPlatforms = 'artist_platforms';
    case HistoryHeroBanner = 'history_hero_banner';
    case HistoryAbout = 'history_about';
    case HistoryExplore = 'history_explore';
    case HistoryStroll = 'history_stroll';
    case HistoryLocations = 'history_locations';
    case HistoryTickets = 'history_tickets';
    case HistoryDetailHero = 'history_detail_hero';
    case HistoryDetailExplore = 'history_detail_explore';
    case HistoryDetailSignificance = 'history_detail_significance';
    case HistoryDetailRelevance = 'history_detail_relevance';
    case HistoryDetailLocation = 'history_detail_location';

    public function label(): string
    {
        return match ($this) {
            self::AboutUs => 'About Us',
            self::HeroBanner => 'Hero Banner',
            self::AboutSection => 'About Section',
            self::ExploreTileA => 'Explore Tile A',
            self::ExploreTileB => 'Explore Tile B',
            self::ExploreTileC => 'Explore Tile C',
            self::ExploreTileD => 'Explore Tile D',
            self::HowItWorks => 'How It Works',
            self::RestaurantCards => 'Restaurant Cards',
            self::JazzCard => 'Jazz Card',
            self::YummyCard => 'Yummy Card',
            self::DanceCard => 'Dance Card',
            self::StoriesCard => 'Stories Card',
            self::HistoryCard => 'History Card',
            self::HistoryCards => 'History Cards',
            self::Locations => 'Locations',
            self::EventHero => 'Event Hero',
            self::EventMeta => 'Event Meta',
            self::EventDescription => 'Event Description',
            self::AlbumsHighlights => 'Albums Highlights',
            self::ArtistOverview => 'Artist Overview',
            self::FestivalPasses => 'Festival Passes',
            self::StoryCards => 'Story Cards',
            self::StoryInfo => 'Story Info',
            self::StoryInfoPanels => 'Story Info Panels',
            self::StoryHighlights => 'Story Highlights',
            self::StoryMediaSchedule => 'Story Media Schedule',
            self::ArtistsSection => 'Artists Section',
            self::ProgramSection => 'Program Section',
            self::PassesSection => 'Passes Section',
            self::ArtistHero => 'Artist Hero',
            self::ArtistTracks => 'Artist Tracks',
            self::ArtistCareer => 'Artist Career',
            self::ArtistSchedule => 'Artist Schedule',
            self::ArtistGallery => 'Artist Gallery',
            self::ArtistPlatforms => 'Artist Platforms',
            self::Reservation => 'Reservation',
            self::HistoryHeroBanner => 'History Hero Banner',
            self::HistoryAbout => 'History About',
            self::HistoryExplore => 'History Explore',
            self::HistoryStroll => 'History Stroll',
            self::HistoryLocations => 'History Locations',
            self::HistoryTickets => 'History Tickets',
            self::HistoryDetailHero => 'History Detail Hero',
            self::HistoryDetailExplore => 'History Detail Explore',
            self::HistoryDetailSignificance => 'History Detail Significance',
            self::HistoryDetailRelevance => 'History Detail Relevance',
            self::HistoryDetailLocation => 'History Detail Location',
            default => ucwords(str_replace('_', ' ', $this->value)),
        };
    }
}