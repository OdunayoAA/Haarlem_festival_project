<?php

namespace App\Mappers\Homepage;

use App\Models\Admin\Homepage\HomepageAboutInput;
use App\Models\Admin\Homepage\HomepageExploreInput;
use App\Models\Admin\Homepage\HomepageExploreTileInput;
use App\Models\Admin\Homepage\HomepageFeatureCardInput;
use App\Models\Admin\Homepage\HomepageHeroInput;
use App\Models\Admin\Homepage\HomepageLandingPageInput;
use App\Models\Admin\Homepage\HomepageLocationsInput;
use App\Models\Admin\Homepage\HomepageNightlifeCardInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class HomepageLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, HomepageLandingPageInput $stored): HomepageLandingPageInput
    {
        return new HomepageLandingPageInput(
            $this->hero($post, $files, $stored),
            $this->about($post, $files, $stored),
            $this->explore($post, $stored),
            $this->tile($post, $files, $stored->tileA, 'tile_a'),
            $this->tile($post, $files, $stored->tileB, 'tile_b'),
            $this->tile($post, $files, $stored->tileC, 'tile_c'),
            $this->tile($post, $files, $stored->tileD, 'tile_d'),
            $this->nightlife($post, $files, $stored->jazzCard, 'jazz_card'),
            $this->nightlife($post, $files, $stored->danceCard, 'dance_card'),
            $this->feature($post, $files, $stored->historyCard, 'history_card'),
            $this->feature($post, $files, $stored->storiesCard, 'stories_card'),
            $this->feature($post, $files, $stored->yummyCard, 'yummy_card'),
            new HomepageLocationsInput($this->text($post, 'locations_title', $stored->locations->title)),
        );
    }

    private function hero(array $post, array $files, HomepageLandingPageInput $stored): HomepageHeroInput
    {
        return new HomepageHeroInput($this->text($post, 'hero_eyebrow', $stored->hero->eyebrow), $this->text($post, 'hero_wordmark', $stored->hero->wordmark), $this->text($post, 'hero_ribbon_text', $stored->hero->ribbonText), $this->text($post, 'hero_image_alt', $stored->hero->imageAlt), $this->text($post, 'hero_image_url', $stored->hero->imageUrl), $this->uploads->mapUpload($files, 'hero_image_upload'));
    }

    private function about(array $post, array $files, HomepageLandingPageInput $stored): HomepageAboutInput
    {
        return new HomepageAboutInput($this->text($post, 'about_title', $stored->about->title), $this->text($post, 'about_accent_word', $stored->about->accentWord), $this->text($post, 'about_label_text', $stored->about->labelText), $this->text($post, 'about_body', $stored->about->body), $this->text($post, 'about_primary_image_url', $stored->about->primaryImageUrl), $this->uploads->mapUpload($files, 'about_primary_image_upload'), $this->text($post, 'about_secondary_image_url', $stored->about->secondaryImageUrl), $this->uploads->mapUpload($files, 'about_secondary_image_upload'), $this->text($post, 'about_days_label', $stored->about->daysLabel), $this->text($post, 'about_event_types_label', $stored->about->eventTypesLabel), $this->text($post, 'about_venues_label', $stored->about->venuesLabel));
    }

    private function explore(array $post, HomepageLandingPageInput $stored): HomepageExploreInput
    {
        return new HomepageExploreInput($this->text($post, 'explore_label_text', $stored->explore->labelText), $this->text($post, 'explore_title', $stored->explore->title), $this->text($post, 'explore_body', $stored->explore->body), $this->text($post, 'explore_button_text', $stored->explore->buttonText), $this->text($post, 'explore_button_url', $stored->explore->buttonUrl));
    }

    private function tile(array $post, array $files, HomepageExploreTileInput $stored, string $prefix): HomepageExploreTileInput
    {
        return new HomepageExploreTileInput($this->text($post, $prefix . '_content', $stored->content), $this->text($post, $prefix . '_image_url', $stored->imageUrl), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function nightlife(array $post, array $files, HomepageNightlifeCardInput $stored, string $prefix): HomepageNightlifeCardInput
    {
        return new HomepageNightlifeCardInput($this->text($post, $prefix . '_label_text', $stored->labelText), $this->text($post, $prefix . '_title', $stored->title), $this->text($post, $prefix . '_body', $stored->body), $this->text($post, $prefix . '_button_text', $stored->buttonText), $this->text($post, $prefix . '_button_url', $stored->buttonUrl), $this->text($post, $prefix . '_image_url', $stored->imageUrl), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function feature(array $post, array $files, HomepageFeatureCardInput $stored, string $prefix): HomepageFeatureCardInput
    {
        return new HomepageFeatureCardInput($this->text($post, $prefix . '_title', $stored->title), $this->text($post, $prefix . '_body', $stored->body), $this->text($post, $prefix . '_image_url', $stored->imageUrl), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }
}
