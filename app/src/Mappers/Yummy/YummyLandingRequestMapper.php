<?php

namespace App\Mappers\Yummy;

use App\Models\Admin\Yummy\YummyHowItWorksStepInput;
use App\Models\Admin\Yummy\YummyLandingAboutInput;
use App\Models\Admin\Yummy\YummyLandingHeroInput;
use App\Models\Admin\Yummy\YummyLandingPageInput;
use App\Models\Admin\Yummy\YummyLandingRestaurantCardsInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class YummyLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, YummyLandingPageInput $stored): YummyLandingPageInput
    {
        return new YummyLandingPageInput($this->hero($post, $files, $stored), $this->about($post, $files, $stored), $this->step($post, $files, $stored->stepOne, 'step_one'), $this->step($post, $files, $stored->stepTwo, 'step_two'), $this->step($post, $files, $stored->stepThree, 'step_three'), $this->restaurantCards($post, $stored));
    }

    private function hero(array $post, array $files, YummyLandingPageInput $stored): YummyLandingHeroInput
    {
        return new YummyLandingHeroInput($this->text($post, 'hero_title', $stored->hero->title), $this->text($post, 'hero_label_text', $stored->hero->labelText), $this->text($post, 'hero_body', $stored->hero->body), $this->text($post, 'hero_image_url', $stored->hero->imageUrl), $this->uploads->mapUpload($files, 'hero_image_upload'));
    }

    private function about(array $post, array $files, YummyLandingPageInput $stored): YummyLandingAboutInput
    {
        return new YummyLandingAboutInput($this->text($post, 'about_title', $stored->about->title), $this->text($post, 'about_label_text', $stored->about->labelText), $this->text($post, 'about_body', $stored->about->body), $this->text($post, 'about_image_url', $stored->about->imageUrl), $this->uploads->mapUpload($files, 'about_image_upload'));
    }

    private function step(array $post, array $files, YummyHowItWorksStepInput $stored, string $prefix): YummyHowItWorksStepInput
    {
        return new YummyHowItWorksStepInput($this->text($post, $prefix . '_title', $stored->title), $this->text($post, $prefix . '_body', $stored->body), $this->text($post, $prefix . '_image_url', $stored->imageUrl), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function restaurantCards(array $post, YummyLandingPageInput $stored): YummyLandingRestaurantCardsInput
    {
        return new YummyLandingRestaurantCardsInput($this->text($post, 'restaurant_cards_title', $stored->restaurantCards->title), $this->text($post, 'restaurant_cards_body', $stored->restaurantCards->body));
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }
}
