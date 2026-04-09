<?php

namespace App\Mappers\Story;

use App\Models\Admin\Story\StoryGalleryImageInput;
use App\Models\Admin\Story\StoryLandingAboutInput;
use App\Models\Admin\Story\StoryLandingCardsInput;
use App\Models\Admin\Story\StoryLandingHeroInput;
use App\Models\Admin\Story\StoryLandingInfoInput;
use App\Models\Admin\Story\StoryLandingPageInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class StoryLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, StoryLandingPageInput $stored): StoryLandingPageInput
    {
        return new StoryLandingPageInput($this->hero($post, $files, $stored), $this->about($post, $files, $stored), $this->info($post, $files, $stored), $this->cards($post, $stored));
    }

    private function hero(array $post, array $files, StoryLandingPageInput $stored): StoryLandingHeroInput
    {
        return new StoryLandingHeroInput($this->text($post, 'hero_title', $stored->hero->title), $this->text($post, 'hero_image_url', $stored->hero->imageUrl), $this->text($post, 'hero_eyebrow', $stored->hero->eyebrow), $this->text($post, 'hero_subline', $stored->hero->subline), $this->text($post, 'hero_subtitle', $stored->hero->subtitle), $this->text($post, 'hero_image_alt', $stored->hero->imageAlt), $this->uploads->mapUpload($files, 'hero_image_upload'));
    }

    private function about(array $post, array $files, StoryLandingPageInput $stored): StoryLandingAboutInput
    {
        return new StoryLandingAboutInput($this->text($post, 'about_title', $stored->about->title), $this->text($post, 'about_subtitle', $stored->about->subtitle), $this->text($post, 'about_label_text', $stored->about->labelText), $this->text($post, 'about_body', $stored->about->body), $this->text($post, 'about_button_text', $stored->about->buttonText), $this->text($post, 'about_button_url', $stored->about->buttonUrl), $this->text($post, 'about_image_url', $stored->about->imageUrl), $this->text($post, 'about_image_card_label', $stored->about->imageCardLabel), $this->text($post, 'about_image_alt', $stored->about->imageAlt), $this->uploads->mapUpload($files, 'about_image_upload'));
    }

    private function info(array $post, array $files, StoryLandingPageInput $stored): StoryLandingInfoInput
    {
        return new StoryLandingInfoInput($this->text($post, 'info_expect_title', $stored->info->expectTitle), $this->text($post, 'info_expect_body', $stored->info->expectBody), $this->text($post, 'info_budget_title', $stored->info->budgetTitle), $this->text($post, 'info_budget_body', $stored->info->budgetBody), $this->text($post, 'info_button_label', $stored->info->buttonLabel), $this->text($post, 'info_button_href', $stored->info->buttonHref), $this->galleryImage($post, $files, 'info_gallery_1', $stored->info->galleryImageOne), $this->galleryImage($post, $files, 'info_gallery_2', $stored->info->galleryImageTwo), $this->galleryImage($post, $files, 'info_gallery_3', $stored->info->galleryImageThree), $this->galleryImage($post, $files, 'info_gallery_4', $stored->info->galleryImageFour));
    }

    private function cards(array $post, StoryLandingPageInput $stored): StoryLandingCardsInput
    {
        return new StoryLandingCardsInput($this->text($post, 'cards_title', $stored->cards->title), $this->text($post, 'cards_intro_body', $stored->cards->introBody), $this->text($post, 'cards_filters_label', $stored->cards->filtersLabel), $this->text($post, 'cards_all_filter_label', $stored->cards->allFilterLabel), $this->text($post, 'cards_time_label', $stored->cards->timeLabel), $this->text($post, 'cards_location_label', $stored->cards->locationLabel), $this->text($post, 'cards_action_label', $stored->cards->cardActionLabel), $this->text($post, 'cards_bottom_eyebrow', $stored->cards->bottomCtaEyebrow), $this->text($post, 'cards_bottom_title', $stored->cards->bottomCtaTitle), $this->text($post, 'cards_bottom_body', $stored->cards->bottomCtaBody), $this->text($post, 'cards_bottom_button_label', $stored->cards->bottomCtaButtonLabel), $this->text($post, 'cards_bottom_button_href', $stored->cards->bottomCtaButtonHref));
    }

    private function galleryImage(array $post, array $files, string $prefix, StoryGalleryImageInput $stored): StoryGalleryImageInput
    {
        return new StoryGalleryImageInput($this->text($post, $prefix . '_url', $stored->imageUrl), $this->text($post, $prefix . '_alt', $stored->altText), $this->uploads->mapUpload($files, $prefix . '_upload'));
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }
}
