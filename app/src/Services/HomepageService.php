<?php

namespace App\Services;

use App\Models\Homepage;
use App\Repositories\HomepageRepository;
use App\Repositories\IHomepageRepository;

final class HomepageService implements IHomepageService
{
    public static function createDefault(): self
    {
        return new self(new HomepageRepository());
    }

    public function __construct(private IHomepageRepository $repo) {}

    public function get(): Homepage
    {
        return $this->repo->get();
    }

    public function update(array $post, array $files): void
    {
        $h = $this->fromPost($post);

        // business validation example
        if ($h->stats_days < 1) throw new \Exception('Stats days must be at least 1');
        if ($h->stats_event_count < 1) throw new \Exception('Stats event count must be at least 1');

        $this->repo->update($h);
        $this->saveImages($files);
    }

    private function fromPost(array $p): Homepage
    {
        return new Homepage(
            1,

            null,
            $this->s($p, 'hero_kicker', 'THE'),
            $this->s($p, 'hero_title', 'HAARLEM'),
            $this->s($p, 'hero_subtitle', 'FESTIVAL'),

            $this->i($p, 'stats_days', 4),
            $this->i($p, 'stats_event_count', 5),
            $this->s($p, 'stats_venue_count_label', '20+'),
            null,
            null,

            $this->s($p, 'about_kicker', 'About'),
            $this->s($p, 'about_title', 'Experience THE FESTIVAL'),
            $this->html($p, 'about_body_html'),

            $this->s($p, 'explore_kicker', 'Explore'),
            $this->s($p, 'explore_title', ''),
            $this->html($p, 'explore_body_html'),
            $this->s($p, 'explore_btn_label', 'Explore the locations'),
            $this->url($p, 'explore_btn_href', '#'),

            $this->mode($p, 'explore_tile_a_mode', 'image'),
            $this->sOpt($p, 'explore_tile_a_text'),
            null,

            $this->mode($p, 'explore_tile_b_mode', 'text'),
            $this->sOpt($p, 'explore_tile_b_text'),
            null,

            $this->mode($p, 'explore_tile_c_mode', 'text'),
            $this->sOpt($p, 'explore_tile_c_text'),
            null,

            $this->mode($p, 'explore_tile_d_mode', 'image'),
            $this->sOpt($p, 'explore_tile_d_text'),
            null,

            null,
            $this->s($p, 'history_kicker', 'Explore'),
            $this->s($p, 'history_title', ''),
            $this->html($p, 'history_body_html'),
            $this->s($p, 'history_btn_label', 'Explore History'),
            $this->url($p, 'history_btn_href', '#'),

            null,
            $this->s($p, 'stories_kicker', 'Explore'),
            $this->s($p, 'stories_title', ''),
            $this->html($p, 'stories_body_html'),
            $this->s($p, 'stories_btn_label', 'Discover Stories'),
            $this->url($p, 'stories_btn_href', '#'),

            $this->s($p, 'promo_jazz_tag', 'Explore'),
            $this->s($p, 'promo_jazz_title', ''),
            $this->s($p, 'promo_jazz_body', ''),
            null,
            $this->s($p, 'promo_jazz_btn_label', 'Explore More'),
            $this->url($p, 'promo_jazz_btn_href', '#'),

            $this->s($p, 'promo_late_tag', 'Explore'),
            $this->s($p, 'promo_late_title', ''),
            $this->s($p, 'promo_late_body', ''),
            null,
            $this->s($p, 'promo_late_btn_label', 'Explore More'),
            $this->url($p, 'promo_late_btn_href', '#'),

            $this->s($p, 'food_bg_word', 'FOOD FOOD FOOD FOOD FOOD FOOD'),
            $this->s($p, 'food_title', 'YUMMY Experience'),
            $this->s($p, 'food_subtitle', 'Where Haarlem comes to taste.'),
            $this->html($p, 'food_body_html'),
            $this->s($p, 'food_btn_label', 'Explore Restaurants'),
            $this->url($p, 'food_btn_href', '#'),
            null,
            null,

            $this->s($p, 'locations_title', 'Check locations'),
            $this->s($p, 'locations_subtitle', 'Filter by Event Type'),
            $this->html($p, 'locations_body_html'),
            null
        );
    }

    private function saveImages(array $files): void
    {
        foreach ($this->uploadMap() as $fileKey => $column) {
            $this->tryUpload($files, $fileKey, $column);
        }
    }

    private function uploadMap(): array
    {
        return [
            'hero_image_path' => 'hero_image_path',

            'stats_image_left_path' => 'stats_image_left_path',
            'stats_image_right_path' => 'stats_image_right_path',

            'explore_tile_a_image_path' => 'explore_tile_a_image_path',
            'explore_tile_b_image_path' => 'explore_tile_b_image_path',
            'explore_tile_c_image_path' => 'explore_tile_c_image_path',
            'explore_tile_d_image_path' => 'explore_tile_d_image_path',

            'history_image_path' => 'history_image_path',
            'stories_image_path' => 'stories_image_path',

            'promo_jazz_image_path' => 'promo_jazz_image_path',
            'promo_late_image_path' => 'promo_late_image_path',

            'food_image_left_path' => 'food_image_left_path',
            'food_image_right_path' => 'food_image_right_path',

            'locations_map_image_path' => 'locations_map_image_path',
        ];
    }

    private function tryUpload(array $files, string $fileKey, string $column): void
    {
        $f = $files[$fileKey] ?? null;
        $path = $f ? $this->storeImage($f) : null;
        if ($path) $this->repo->updateImage($column, $path);
    }

    private function storeImage(array $file): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
        if (($file['size'] ?? 0) > 3_000_000) throw new \Exception('Image too large (max 3MB)');

        $tmp = (string)($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) throw new \Exception('Invalid upload');

        $mime = mime_content_type($tmp) ?: '';
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
        if (!$ext) throw new \Exception('Only JPG/PNG/WEBP allowed');

        $dir = __DIR__ . '/../../public/uploads';
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        $name = bin2hex(random_bytes(16)) . '.' . $ext;
        if (!move_uploaded_file($tmp, $dir . '/' . $name)) throw new \Exception('Upload failed');

        return '/uploads/' . $name;
    }

    private function html(array $p, string $k): string
    {
        return $this->cleanHtml((string)($p[$k] ?? ''));
    }

    private function cleanHtml(string $html): string
    {
        $html = preg_replace('~<\s*script[^>]*>.*?<\s*/\s*script\s*>~is', '', $html) ?? '';
        // allow basic formatting only
        return strip_tags($html, '<p><br><b><strong><i><em><ul><ol><li><a>');
    }

    private function mode(array $p, string $k, string $d): string
    {
        $v = strtolower(trim((string)($p[$k] ?? $d)));
        return in_array($v, ['image', 'text'], true) ? $v : $d;
    }

    private function url(array $p, string $k, string $d): string
    {
        $v = trim((string)($p[$k] ?? $d));
        if ($v === '') return $d;
        // allow internal only (/something) or '#'
        if ($v === '#' || str_starts_with($v, '/')) return $v;
        return $d;
    }

    private function s(array $p, string $k, string $d): string
    {
        $v = trim((string)($p[$k] ?? $d));
        return $v === '' ? $d : $v;
    }

    private function sOpt(array $p, string $k): ?string
    {
        $v = trim((string)($p[$k] ?? ''));
        return $v === '' ? null : $v;
    }

    private function i(array $p, string $k, int $d): int
    {
        $v = (int)($p[$k] ?? $d);
        return $v > 0 ? $v : $d;
    }
}