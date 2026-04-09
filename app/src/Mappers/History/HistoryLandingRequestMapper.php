<?php

namespace App\Mappers\History;

use App\Models\Admin\History\HistoryLandingAboutInput;
use App\Models\Admin\History\HistoryLandingExploreInput;
use App\Models\Admin\History\HistoryLandingHeroInput;
use App\Models\Admin\History\HistoryLandingLocationsInput;
use App\Models\Admin\History\HistoryLandingPageInput;
use App\Models\Admin\History\HistoryLandingStrollInput;
use App\Models\Admin\History\HistoryLandingTicketsInput;
use App\Models\Admin\History\HistoryTicketCardInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class HistoryLandingRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, HistoryLandingPageInput $stored): HistoryLandingPageInput
    {
        return new HistoryLandingPageInput($this->hero($post, $files, $stored), $this->about($post, $files, $stored), $this->explore($post, $files, $stored), $this->stroll($post, $stored), new HistoryLandingLocationsInput($this->text($post, 'locations_view_button_label', $stored->locations->viewButtonLabel)), $this->tickets($post, $files, $stored));
    }

    private function hero(array $post, array $files, HistoryLandingPageInput $stored): HistoryLandingHeroInput
    {
        return new HistoryLandingHeroInput($this->text($post, 'hero_text_top', $stored->hero->heroTextTop), $this->text($post, 'hero_text_middle', $stored->hero->heroTextMiddle), $this->text($post, 'hero_text_bottom', $stored->hero->heroTextBottom), $this->text($post, 'hero_button_text', $stored->hero->buttonText), $this->text($post, 'hero_button_url', $stored->hero->buttonUrl), $this->text($post, 'hero_background_image_url', $stored->hero->backgroundImageUrl), $this->uploads->mapUpload($files, 'hero_background_image_upload'), $this->text($post, 'hero_sphere_image_url', $stored->hero->sphereImageUrl), $this->uploads->mapUpload($files, 'hero_sphere_image_upload'), $this->text($post, 'hero_sphere_caption', $stored->hero->sphereCaption));
    }

    private function about(array $post, array $files, HistoryLandingPageInput $stored): HistoryLandingAboutInput
    {
        return new HistoryLandingAboutInput($this->text($post, 'about_label_text', $stored->about->labelText), $this->text($post, 'about_heading', $stored->about->heading), $this->text($post, 'about_body', $stored->about->body), $this->text($post, 'about_card_image_url', $stored->about->cardImageUrl), $this->uploads->mapUpload($files, 'about_card_image_upload'), $this->text($post, 'about_card_bullet_text', $stored->about->cardBulletText), $this->text($post, 'about_card_heading', $stored->about->cardHeading));
    }

    private function explore(array $post, array $files, HistoryLandingPageInput $stored): HistoryLandingExploreInput
    {
        return new HistoryLandingExploreInput($this->text($post, 'explore_label_text', $stored->explore->labelText), $this->text($post, 'explore_heading', $stored->explore->heading), $this->text($post, 'explore_body_text', $stored->explore->bodyText), $this->text($post, 'explore_button_text', $stored->explore->buttonText), $this->text($post, 'explore_button_url', $stored->explore->buttonUrl), $this->text($post, 'explore_top_left_image_url', $stored->explore->topLeftImageUrl), $this->uploads->mapUpload($files, 'explore_top_left_image_upload'), $this->text($post, 'explore_top_left_text', $stored->explore->topLeftText), $this->text($post, 'explore_top_right_text', $stored->explore->topRightText), $this->text($post, 'explore_bottom_left_text', $stored->explore->bottomLeftText), $this->text($post, 'explore_bottom_right_image_url', $stored->explore->bottomRightImageUrl), $this->uploads->mapUpload($files, 'explore_bottom_right_image_upload'), $this->text($post, 'explore_bottom_right_text', $stored->explore->bottomRightText));
    }

    private function stroll(array $post, HistoryLandingPageInput $stored): HistoryLandingStrollInput
    {
        return new HistoryLandingStrollInput($this->text($post, 'stroll_heading', $stored->stroll->heading), $this->text($post, 'stroll_subtitle', $stored->stroll->subtitle));
    }

    private function tickets(array $post, array $files, HistoryLandingPageInput $stored): HistoryLandingTicketsInput
    {
        return new HistoryLandingTicketsInput($this->text($post, 'tickets_heading', $stored->tickets->heading), $this->text($post, 'tickets_intro', $stored->tickets->intro), $this->ticket($post, $files, $stored->tickets->regularTicket, 'regular_ticket'), $this->ticket($post, $files, $stored->tickets->familyTicket, 'family_ticket'), $this->text($post, 'tickets_days_text', $stored->tickets->daysText), $this->text($post, 'tickets_times_text', $stored->tickets->timesText), $this->text($post, 'tickets_languages_text', $stored->tickets->languagesText), $this->integer($post, 'tickets_max_spots', $stored->tickets->maxSpots), $stored->tickets->eventId);
    }

    private function ticket(array $post, array $files, HistoryTicketCardInput $stored, string $prefix): HistoryTicketCardInput
    {
        return new HistoryTicketCardInput($this->text($post, $prefix . '_title', $stored->title), $this->text($post, $prefix . '_subtitle', $stored->subtitle), $this->text($post, $prefix . '_price_label', $stored->priceLabel), $this->text($post, $prefix . '_price', $stored->price), $this->text($post, $prefix . '_perk_one', $stored->perkOne), $this->text($post, $prefix . '_perk_two', $stored->perkTwo), $this->text($post, $prefix . '_perk_three', $stored->perkThree), $this->text($post, $prefix . '_image_url', $stored->imageUrl), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }

    private function integer(array $post, string $key, int $fallback): int
    {
        return is_numeric((string) ($post[$key] ?? null)) ? (int) $post[$key] : $fallback;
    }
}
