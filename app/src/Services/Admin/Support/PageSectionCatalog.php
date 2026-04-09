<?php

namespace App\Services\Admin\Support;

final class PageSectionCatalog
{
    /**
     * @return string[]
     */
    public function forPageDefinition(string $code): array
    {
        return match ($code) {
            'fixed-home' => ['hero_banner', 'about_section', 'explore', 'explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d', 'jazz_card', 'dance_card', 'stories_card', 'history_card', 'yummy_card', 'locations'],
            'landing-jazz' => ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'detail-jazz-event' => ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery'],
            'landing-stories' => ['hero_banner', 'about_section', 'story_info', 'story_cards'],
            'detail-stories-event' => ['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery'],
            'landing-yummy' => ['hero_banner', 'about_section', 'how_it_works', 'how_it_works', 'how_it_works', 'restaurant_cards'],
            'detail-yummy-event' => ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery', 'reservation'],
            'landing-history' => ['history_hero_banner', 'history_about', 'history_explore', 'history_stroll', 'history_locations', 'history_tickets'],
            'detail-history-event' => ['history_detail_hero', 'history_detail_explore', 'history_detail_significance', 'history_detail_relevance', 'history_detail_location'],
            'landing-dance' => ['hero_banner', 'about_section', 'artists_section', 'program_section', 'festival_passes'],
            'detail-dance-artist' => ['artist_hero', 'artist_tracks', 'artist_career', 'artist_schedule', 'artist_gallery', 'artist_platforms'],
            default => [],
        };
    }
}
