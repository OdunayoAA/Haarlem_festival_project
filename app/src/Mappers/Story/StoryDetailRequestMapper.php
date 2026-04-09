<?php

namespace App\Mappers\Story;

use App\Models\Admin\Story\StoryDetailPageInput;
use App\Models\Admin\Story\StoryGalleryImageInput;
use App\Models\Admin\Story\StoryGallerySectionInput;
use App\Models\Admin\Story\StoryHeroSectionInput;
use App\Models\Admin\Story\StoryHighlightCardInput;
use App\Models\Admin\Story\StoryHighlightsSectionInput;
use App\Models\Admin\Story\StoryInfoPanelsSectionInput;
use App\Models\Admin\Story\StoryMediaScheduleSectionInput;
use App\Services\Admin\Support\AdminUploadStorage;

final class StoryDetailRequestMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    public function fromRequest(array $post, array $files, StoryDetailPageInput $fallback): StoryDetailPageInput
    {
        return new StoryDetailPageInput(
            $this->hero($post, $files, $fallback->hero),
            $this->infoPanels($post, $fallback->infoPanels),
            $this->highlights($post, $files, $fallback->highlights),
            $this->mediaSchedule($post, $files, $fallback->mediaSchedule),
            $this->gallery($post, $files, $fallback->gallery),
        );
    }

    private function hero(array $post, array $files, StoryHeroSectionInput $fallback): StoryHeroSectionInput
    {
        return new StoryHeroSectionInput(trim((string) ($post['hero_image_url'] ?? $fallback->imageUrl)), trim((string) ($post['hero_back_label'] ?? '')), trim((string) ($post['hero_paragraph_one'] ?? '')), trim((string) ($post['hero_paragraph_two'] ?? '')), trim((string) ($post['hero_paragraph_three'] ?? '')), trim((string) ($post['hero_image_caption'] ?? '')), trim((string) ($post['hero_reserve_label'] ?? '')), trim((string) ($post['hero_image_alt'] ?? '')), $this->uploads->mapUpload($files, 'hero_image_upload'));
    }

    private function infoPanels(array $post, StoryInfoPanelsSectionInput $fallback): StoryInfoPanelsSectionInput
    {
        return new StoryInfoPanelsSectionInput(trim((string) ($post['left_info_title'] ?? '')), trim((string) ($post['left_info_body'] ?? '')), trim((string) ($post['left_info_note'] ?? '')), trim((string) ($post['right_info_title'] ?? '')), trim((string) ($post['right_info_body'] ?? '')));
    }

    private function highlights(array $post, array $files, StoryHighlightsSectionInput $fallback): StoryHighlightsSectionInput
    {
        return new StoryHighlightsSectionInput(trim((string) ($post['highlights_title'] ?? '')), $this->highlight($post, $files, 'highlight1', $fallback->cardOne), $this->highlight($post, $files, 'highlight2', $fallback->cardTwo), $this->highlight($post, $files, 'highlight3', $fallback->cardThree));
    }

    private function highlight(array $post, array $files, string $prefix, StoryHighlightCardInput $fallback): StoryHighlightCardInput
    {
        return new StoryHighlightCardInput(trim((string) ($post[$prefix . '_title'] ?? '')), trim((string) ($post[$prefix . '_body'] ?? '')), trim((string) ($post[$prefix . '_image_url'] ?? $fallback->imageUrl)), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }

    private function mediaSchedule(array $post, array $files, StoryMediaScheduleSectionInput $fallback): StoryMediaScheduleSectionInput
    {
        return new StoryMediaScheduleSectionInput(trim((string) ($post['media_left_title'] ?? '')), trim((string) ($post['media_left_image'] ?? $fallback->mediaLeftImage)), trim((string) ($post['media_left_image_alt'] ?? '')), trim((string) ($post['preview_video'] ?? '')), trim((string) ($post['preview_title'] ?? '')), trim((string) ($post['preview_meta'] ?? '')), trim((string) ($post['preview_tip_primary'] ?? '')), trim((string) ($post['preview_tip_secondary'] ?? '')), trim((string) ($post['media_right_title'] ?? '')), trim((string) ($post['schedule_intro'] ?? '')), trim((string) ($post['schedule_note'] ?? '')), trim((string) ($post['schedule_day_label'] ?? '')), trim((string) ($post['schedule_time_label'] ?? '')), trim((string) ($post['schedule_show_label'] ?? '')), trim((string) ($post['schedule_language_label'] ?? '')), trim((string) ($post['schedule_price_label'] ?? '')), trim((string) ($post['schedule_action_label'] ?? '')), $this->uploads->mapUpload($files, 'media_left_image_upload'));
    }

    private function gallery(array $post, array $files, StoryGallerySectionInput $fallback): StoryGallerySectionInput
    {
        return new StoryGallerySectionInput(trim((string) ($post['gallery_title'] ?? '')), $this->galleryImage($post, $files, 'gallery1', $fallback->imageOne), $this->galleryImage($post, $files, 'gallery2', $fallback->imageTwo), $this->galleryImage($post, $files, 'gallery3', $fallback->imageThree));
    }

    private function galleryImage(array $post, array $files, string $prefix, StoryGalleryImageInput $fallback): StoryGalleryImageInput
    {
        return new StoryGalleryImageInput(trim((string) ($post[$prefix . '_image_url'] ?? $fallback->imageUrl)), trim((string) ($post[$prefix . '_alt'] ?? '')), $this->uploads->mapUpload($files, $prefix . '_image_upload'));
    }
}
