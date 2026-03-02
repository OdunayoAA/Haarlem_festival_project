<?php

namespace App\Repositories;

use App\Framework\BaseRepository;
use App\Models\Homepage;

final class HomepageRepository extends BaseRepository implements IHomepageRepository
{
    private const TABLE = 'homepage_content';

    public function get(): Homepage
    {
        $r = $this->fetchOne("SELECT * FROM " . self::TABLE . " WHERE id=1 LIMIT 1");
        return $r ? $this->map($r) : new Homepage();
    }

    public function update(Homepage $h): void
    {
        $this->exec($this->updateSql(), $this->params($h));
    }

    public function updateImage(string $column, string $path): void
    {
        if (!in_array($column, $this->imageColumns(), true)) return;

        // column is whitelisted above -> safe to embed
        $this->exec("UPDATE " . self::TABLE . " SET `$column`=? WHERE id=1", [$path]);
    }

    private function map(array $r): Homepage
    {
        return new Homepage(
            (int)($r['id'] ?? 1),

            $r['hero_image_path'] ?? null,
            (string)($r['hero_kicker'] ?? 'THE'),
            (string)($r['hero_title'] ?? 'HAARLEM'),
            (string)($r['hero_subtitle'] ?? 'FESTIVAL'),

            (int)($r['stats_days'] ?? 4),
            (int)($r['stats_event_count'] ?? 5),
            (string)($r['stats_venue_count_label'] ?? '20+'),
            $r['stats_image_left_path'] ?? null,
            $r['stats_image_right_path'] ?? null,

            (string)($r['about_kicker'] ?? 'About'),
            (string)($r['about_title'] ?? 'Experience THE FESTIVAL'),
            (string)($r['about_body_html'] ?? ''),

            (string)($r['explore_kicker'] ?? 'Explore'),
            (string)($r['explore_title'] ?? ''),
            (string)($r['explore_body_html'] ?? ''),
            (string)($r['explore_btn_label'] ?? 'Explore the locations'),
            (string)($r['explore_btn_href'] ?? '#'),

            (string)($r['explore_tile_a_mode'] ?? 'image'),
            $r['explore_tile_a_text'] ?? null,
            $r['explore_tile_a_image_path'] ?? null,

            (string)($r['explore_tile_b_mode'] ?? 'text'),
            $r['explore_tile_b_text'] ?? null,
            $r['explore_tile_b_image_path'] ?? null,

            (string)($r['explore_tile_c_mode'] ?? 'text'),
            $r['explore_tile_c_text'] ?? null,
            $r['explore_tile_c_image_path'] ?? null,

            (string)($r['explore_tile_d_mode'] ?? 'image'),
            $r['explore_tile_d_text'] ?? null,
            $r['explore_tile_d_image_path'] ?? null,

            $r['history_image_path'] ?? null,
            (string)($r['history_kicker'] ?? 'Explore'),
            (string)($r['history_title'] ?? ''),
            (string)($r['history_body_html'] ?? ''),
            (string)($r['history_btn_label'] ?? 'Explore History'),
            (string)($r['history_btn_href'] ?? '#'),

            $r['stories_image_path'] ?? null,
            (string)($r['stories_kicker'] ?? 'Explore'),
            (string)($r['stories_title'] ?? ''),
            (string)($r['stories_body_html'] ?? ''),
            (string)($r['stories_btn_label'] ?? 'Discover Stories'),
            (string)($r['stories_btn_href'] ?? '#'),

            (string)($r['promo_jazz_tag'] ?? 'Explore'),
            (string)($r['promo_jazz_title'] ?? ''),
            (string)($r['promo_jazz_body'] ?? ''),
            $r['promo_jazz_image_path'] ?? null,
            (string)($r['promo_jazz_btn_label'] ?? 'Explore More'),
            (string)($r['promo_jazz_btn_href'] ?? '#'),

            (string)($r['promo_late_tag'] ?? 'Explore'),
            (string)($r['promo_late_title'] ?? ''),
            (string)($r['promo_late_body'] ?? ''),
            $r['promo_late_image_path'] ?? null,
            (string)($r['promo_late_btn_label'] ?? 'Explore More'),
            (string)($r['promo_late_btn_href'] ?? '#'),

            (string)($r['food_bg_word'] ?? 'FOOD FOOD FOOD FOOD FOOD FOOD'),
            (string)($r['food_title'] ?? 'YUMMY Experience'),
            (string)($r['food_subtitle'] ?? 'Where Haarlem comes to taste.'),
            (string)($r['food_body_html'] ?? ''),
            (string)($r['food_btn_label'] ?? 'Explore Restaurants'),
            (string)($r['food_btn_href'] ?? '#'),
            $r['food_image_left_path'] ?? null,
            $r['food_image_right_path'] ?? null,

            (string)($r['locations_title'] ?? 'Check locations'),
            (string)($r['locations_subtitle'] ?? 'Filter by Event Type'),
            (string)($r['locations_body_html'] ?? ''),
            $r['locations_map_image_path'] ?? null,
        );
    }

    private function updateSql(): string
    {
        return "UPDATE " . self::TABLE . " SET
            hero_kicker=?, hero_title=?, hero_subtitle=?,
            stats_days=?, stats_event_count=?, stats_venue_count_label=?,
            about_kicker=?, about_title=?, about_body_html=?,
            explore_kicker=?, explore_title=?, explore_body_html=?, explore_btn_label=?, explore_btn_href=?,

            explore_tile_a_mode=?, explore_tile_a_text=?,
            explore_tile_b_mode=?, explore_tile_b_text=?,
            explore_tile_c_mode=?, explore_tile_c_text=?,
            explore_tile_d_mode=?, explore_tile_d_text=?,

            history_kicker=?, history_title=?, history_body_html=?, history_btn_label=?, history_btn_href=?,
            stories_kicker=?, stories_title=?, stories_body_html=?, stories_btn_label=?, stories_btn_href=?,

            promo_jazz_tag=?, promo_jazz_title=?, promo_jazz_body=?, promo_jazz_btn_label=?, promo_jazz_btn_href=?,
            promo_late_tag=?, promo_late_title=?, promo_late_body=?, promo_late_btn_label=?, promo_late_btn_href=?,

            food_bg_word=?, food_title=?, food_subtitle=?, food_body_html=?, food_btn_label=?, food_btn_href=?,
            locations_title=?, locations_subtitle=?, locations_body_html=?
        WHERE id=1";
    }

    private function params(Homepage $h): array
    {
        return [
            $h->hero_kicker,
            $h->hero_title,
            $h->hero_subtitle,

            $h->stats_days,
            $h->stats_event_count,
            $h->stats_venue_count_label,

            $h->about_kicker,
            $h->about_title,
            $h->about_body_html,

            $h->explore_kicker,
            $h->explore_title,
            $h->explore_body_html,
            $h->explore_btn_label,
            $h->explore_btn_href,

            $h->explore_tile_a_mode,
            $h->explore_tile_a_text,

            $h->explore_tile_b_mode,
            $h->explore_tile_b_text,

            $h->explore_tile_c_mode,
            $h->explore_tile_c_text,

            $h->explore_tile_d_mode,
            $h->explore_tile_d_text,

            $h->history_kicker,
            $h->history_title,
            $h->history_body_html,
            $h->history_btn_label,
            $h->history_btn_href,

            $h->stories_kicker,
            $h->stories_title,
            $h->stories_body_html,
            $h->stories_btn_label,
            $h->stories_btn_href,

            $h->promo_jazz_tag,
            $h->promo_jazz_title,
            $h->promo_jazz_body,
            $h->promo_jazz_btn_label,
            $h->promo_jazz_btn_href,

            $h->promo_late_tag,
            $h->promo_late_title,
            $h->promo_late_body,
            $h->promo_late_btn_label,
            $h->promo_late_btn_href,

            $h->food_bg_word,
            $h->food_title,
            $h->food_subtitle,
            $h->food_body_html,
            $h->food_btn_label,
            $h->food_btn_href,

            $h->locations_title,
            $h->locations_subtitle,
            $h->locations_body_html,
        ];
    }

    private function imageColumns(): array
    {
        return [
            'hero_image_path',
            'stats_image_left_path',
            'stats_image_right_path',

            'explore_tile_a_image_path',
            'explore_tile_b_image_path',
            'explore_tile_c_image_path',
            'explore_tile_d_image_path',

            'history_image_path',
            'stories_image_path',

            'promo_jazz_image_path',
            'promo_late_image_path',

            'food_image_left_path',
            'food_image_right_path',

            'locations_map_image_path',
        ];
    }
}