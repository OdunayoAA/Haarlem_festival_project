<?php

namespace App\Mappers\Jazz;

use App\Models\Admin\Jazz\JazzLandingAboutInput;
use App\Models\Admin\Jazz\JazzLandingArtistOverviewInput;
use App\Models\Admin\Jazz\JazzFestivalPassInput;
use App\Models\Admin\Jazz\JazzLandingHeroInput;
use App\Models\Admin\Jazz\JazzLandingPageInput;
use App\Models\Admin\Jazz\JazzLandingPassesInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class JazzLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, JazzLandingPageInput $stored): JazzLandingPageInput
    {
        return new JazzLandingPageInput(
            $this->hero($post, $files, $stored),
            $this->about($post, $files, $stored),
            $this->artistOverview($post, $stored),
            $this->passes($post, $stored),
        );
    }

    private function hero(array $post, array $files, JazzLandingPageInput $stored): JazzLandingHeroInput
    {
        return new JazzLandingHeroInput(
            $this->text($post, 'hero_eyebrow', $stored->hero->eyebrow),
            $this->text($post, 'hero_title', $stored->hero->title),
            $this->text($post, 'hero_tagline', $stored->hero->tagline),
            $this->text($post, 'hero_button_text', $stored->hero->buttonText),
            $this->text($post, 'hero_background_image', $stored->hero->backgroundImage),
            $this->uploads->mapUpload($files, 'hero_background_upload'),
        );
    }

    private function about(array $post, array $files, JazzLandingPageInput $stored): JazzLandingAboutInput
    {
        return new JazzLandingAboutInput(
            $this->text($post, 'about_eyebrow', $stored->about->eyebrow),
            $this->text($post, 'about_title', $stored->about->title),
            $this->text($post, 'about_body', $stored->about->body),
            $this->text($post, 'about_image_card_title', $stored->about->imageCardTitle),
            $this->text($post, 'about_image_card_label', $stored->about->imageCardLabel),
            $this->text($post, 'about_image_url', $stored->about->imageUrl),
            $this->uploads->mapUpload($files, 'about_image_upload'),
        );
    }

    private function artistOverview(array $post, JazzLandingPageInput $stored): JazzLandingArtistOverviewInput
    {
        return new JazzLandingArtistOverviewInput(
            $this->text($post, 'artist_overview_intro_text', $stored->artistOverview->introText),
            $this->text($post, 'artist_overview_all_filter_label', $stored->artistOverview->allFilterLabel),
            $this->text($post, 'artist_overview_thursday_filter_label', $stored->artistOverview->thursdayFilterLabel),
            $this->text($post, 'artist_overview_friday_filter_label', $stored->artistOverview->fridayFilterLabel),
            $this->text($post, 'artist_overview_saturday_filter_label', $stored->artistOverview->saturdayFilterLabel),
            $this->text($post, 'artist_overview_sunday_filter_label', $stored->artistOverview->sundayFilterLabel),
            $this->text($post, 'artist_overview_button_label', $stored->artistOverview->cardButtonLabel),
        );
    }

    private function passes(array $post, JazzLandingPageInput $stored): JazzLandingPassesInput
    {
        return new JazzLandingPassesInput(
            $this->text($post, 'passes_title', $stored->passes->title),
            $this->text($post, 'passes_intro_text', $stored->passes->introText),
            $this->text($post, 'passes_empty_text', $stored->passes->emptyText),
            $stored->passes->items,
        );
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }
}
