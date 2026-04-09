<?php

namespace App\Mappers\Dance;

use App\Models\Admin\Dance\DanceLandingAboutInput;
use App\Models\Admin\Dance\DanceLandingArtistsInput;
use App\Models\Admin\Dance\DanceFestivalPassInput;
use App\Models\Admin\Dance\DanceLandingHeroInput;
use App\Models\Admin\Dance\DanceLandingPageInput;
use App\Models\Admin\Dance\DanceLandingPassesInput;
use App\Models\Admin\Dance\DanceLandingProgramInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class DanceLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, DanceLandingPageInput $stored): DanceLandingPageInput
    {
        return new DanceLandingPageInput(
            $this->hero($post, $files, $stored),
            $this->about($post, $files, $stored),
            $this->artists($post, $stored),
            $this->program($post, $stored),
            $this->passes($post, $stored),
        );
    }

    private function hero(array $post, array $files, DanceLandingPageInput $stored): DanceLandingHeroInput
    {
        return new DanceLandingHeroInput(
            $this->text($post, 'hero_eyebrow', $stored->hero->eyebrow),
            $this->text($post, 'hero_title', $stored->hero->title),
            $this->text($post, 'hero_subtitle', $stored->hero->subtitle),
            $this->text($post, 'hero_button_label', $stored->hero->buttonLabel),
            $this->text($post, 'hero_background_image', $stored->hero->backgroundImage),
            $this->uploads->mapUpload($files, 'hero_background_upload'),
        );
    }

    private function about(array $post, array $files, DanceLandingPageInput $stored): DanceLandingAboutInput
    {
        return new DanceLandingAboutInput(
            $this->text($post, 'about_eyebrow', $stored->about->eyebrow),
            $this->text($post, 'about_title', $stored->about->title),
            $this->text($post, 'about_body', $stored->about->body),
            $this->text($post, 'about_image_card_label', $stored->about->imageCardLabel),
            $this->text($post, 'about_image_card_title', $stored->about->imageCardTitle),
            $this->text($post, 'about_image_url', $stored->about->imageUrl),
            $this->uploads->mapUpload($files, 'about_image_upload'),
        );
    }

    private function artists(array $post, DanceLandingPageInput $stored): DanceLandingArtistsInput
    {
        return new DanceLandingArtistsInput($this->text($post, 'artists_title', $stored->artists->title));
    }

    private function program(array $post, DanceLandingPageInput $stored): DanceLandingProgramInput
    {
        return new DanceLandingProgramInput(
            $this->text($post, 'program_title', $stored->program->title),
            $this->text($post, 'program_all_days_label', $stored->program->allDaysLabel),
            $this->text($post, 'program_friday_label', $stored->program->fridayLabel),
            $this->text($post, 'program_saturday_label', $stored->program->saturdayLabel),
            $this->text($post, 'program_sunday_label', $stored->program->sundayLabel),
            $this->text($post, 'program_view_artist_label', $stored->program->viewArtistLabel),
            $this->text($post, 'program_add_to_cart_label', $stored->program->addToCartLabel),
            $this->text($post, 'program_artist_popup_title', $stored->program->artistPopupTitle),
        );
    }

    private function passes(array $post, DanceLandingPageInput $stored): DanceLandingPassesInput
    {
        return new DanceLandingPassesInput(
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
