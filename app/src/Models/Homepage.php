<?php

namespace App\Models;

final class Homepage
{
    public function __construct(
        public int $id = 1,

        // HERO
        public ?string $hero_image_path = null,
        public string $hero_kicker = 'THE',
        public string $hero_title = 'HAARLEM',
        public string $hero_subtitle = 'FESTIVAL',

        // STATS STRIP
        public int $stats_days = 4,
        public int $stats_event_count = 5,
        public string $stats_venue_count_label = '20+',
        public ?string $stats_image_left_path = null,
        public ?string $stats_image_right_path = null,

        // ABOUT
        public string $about_kicker = 'About',
        public string $about_title = 'Experience THE FESTIVAL',
        public string $about_body_html = '',

        // EXPLORE FEATURE
        public string $explore_kicker = 'Explore',
        public string $explore_title = 'Ready to experience Haarlem like never before?',
        public string $explore_body_html = '',
        public string $explore_btn_label = 'Explore the locations',
        public string $explore_btn_href = '#',

        // EXPLORE GRID
        public string $explore_tile_a_mode = 'image',
        public ?string $explore_tile_a_text = null,
        public ?string $explore_tile_a_image_path = null,

        public string $explore_tile_b_mode = 'text',
        public ?string $explore_tile_b_text = null,
        public ?string $explore_tile_b_image_path = null,

        public string $explore_tile_c_mode = 'text',
        public ?string $explore_tile_c_text = null,
        public ?string $explore_tile_c_image_path = null,

        public string $explore_tile_d_mode = 'image',
        public ?string $explore_tile_d_text = null,
        public ?string $explore_tile_d_image_path = null,

        // HISTORY
        public ?string $history_image_path = null,
        public string $history_kicker = 'Explore',
        public string $history_title = 'Step Into Haarlem’s Rich Past',
        public string $history_body_html = '',
        public string $history_btn_label = 'Explore History',
        public string $history_btn_href = '#',

        // STORIES
        public ?string $stories_image_path = null,
        public string $stories_kicker = 'Explore',
        public string $stories_title = 'Hear the City Speak',
        public string $stories_body_html = '',
        public string $stories_btn_label = 'Discover Stories',
        public string $stories_btn_href = '#',

        // PROMO: JAZZ
        public string $promo_jazz_tag = 'Explore',
        public string $promo_jazz_title = 'Let the JAZZ Lead the Night',
        public string $promo_jazz_body = '',
        public ?string $promo_jazz_image_path = null,
        public string $promo_jazz_btn_label = 'Explore More',
        public string $promo_jazz_btn_href = '#',

        // PROMO: LATE
        public string $promo_late_tag = 'Explore',
        public string $promo_late_title = 'Late-Night Beats in Haarlem',
        public string $promo_late_body = '',
        public ?string $promo_late_image_path = null,
        public string $promo_late_btn_label = 'Explore More',
        public string $promo_late_btn_href = '#',

        // FOOD
        public string $food_bg_word = 'FOOD FOOD FOOD FOOD FOOD FOOD',
        public string $food_title = 'YUMMY Experience',
        public string $food_subtitle = 'Where Haarlem comes to taste.',
        public string $food_body_html = '',
        public string $food_btn_label = 'Explore Restaurants',
        public string $food_btn_href = '/yummy',
        public ?string $food_image_left_path = null,
        public ?string $food_image_right_path = null,

        // LOCATIONS
        public string $locations_title = 'Check locations',
        public string $locations_subtitle = 'Filter by Event Type',
        public string $locations_filter_title = 'Filter by Event Type',
        public string $locations_filter_help = "Select the types of events you're interested in",
        public string $locations_filter_show_all_label = 'Show all events',
        public string $locations_filter_food_label = '🍽 Food',
        public string $locations_filter_music_label = '🎵 Music',
        public string $locations_filter_jazz_label = '🎷 Jazz',
        public string $locations_filter_story_label = '📖 Story Telling',
        public string $locations_filter_history_label = '🏛 History',
        public string $locations_filter_dance_label = '💃 Dance',
        public string $locations_body_html = '',
        public ?string $locations_map_image_path = null,
    ) {}
}
