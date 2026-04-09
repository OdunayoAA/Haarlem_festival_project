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
use App\Models\Database\Content\PageSection;
use App\Models\Public\Page\StoryDetailGalleryContent;
use App\Models\Public\Page\StoryDetailHeroContent;
use App\Models\Public\Page\StoryDetailHighlightsContent;
use App\Models\Public\Page\StoryDetailInfoPanelsContent;
use App\Models\Public\Page\StoryDetailMediaScheduleContent;

final class StoryDetailSectionMapper
{
    public function toInput(array $sections): StoryDetailPageInput
    {
        return new StoryDetailPageInput($this->hero($sections['hero']), $this->infoPanels($sections['story_info_panels']), $this->highlights($sections['story_highlights']), $this->mediaSchedule($sections['story_media_schedule']), $this->gallery($sections['gallery']));
    }

    private function hero(PageSection $section): StoryHeroSectionInput
    {
        $content = StoryDetailHeroContent::fromPayload($this->payload($section->content));
        return new StoryHeroSectionInput((string) ($section->imageUrl ?? ''), $content->backLabel, $content->paragraphOne, $content->paragraphTwo, $content->paragraphThree, $content->imageCaption, $content->reserveLabel, $content->imageAlt);
    }

    private function infoPanels(PageSection $section): StoryInfoPanelsSectionInput
    {
        $content = StoryDetailInfoPanelsContent::fromPayload($this->payload($section->content));
        return new StoryInfoPanelsSectionInput($content->leftInfoTitle, $content->leftInfoBody, $content->leftInfoNote, $content->rightInfoTitle, $content->rightInfoBody);
    }

    private function highlights(PageSection $section): StoryHighlightsSectionInput
    {
        $content = StoryDetailHighlightsContent::fromPayload($this->payload($section->content));
        return new StoryHighlightsSectionInput($content->highlightsTitle, new StoryHighlightCardInput($content->highlight1Title, $content->highlight1Body, $content->highlight1Image), new StoryHighlightCardInput($content->highlight2Title, $content->highlight2Body, $content->highlight2Image), new StoryHighlightCardInput($content->highlight3Title, $content->highlight3Body, $content->highlight3Image));
    }

    private function mediaSchedule(PageSection $section): StoryMediaScheduleSectionInput
    {
        $content = StoryDetailMediaScheduleContent::fromPayload($this->payload($section->content));
        return new StoryMediaScheduleSectionInput($content->mediaLeftTitle, $content->mediaLeftImage, $content->mediaLeftImageAlt, $content->previewVideo, $content->previewTitle, $content->previewMeta, $content->previewTipPrimary, $content->previewTipSecondary, $content->mediaRightTitle, $content->scheduleIntro, $content->scheduleNote, $content->scheduleDayLabel, $content->scheduleTimeLabel, $content->scheduleShowLabel, $content->scheduleLanguageLabel, $content->schedulePriceLabel, $content->scheduleActionLabel);
    }

    private function gallery(PageSection $section): StoryGallerySectionInput
    {
        $content = StoryDetailGalleryContent::fromPayload($this->payload($section->content));
        return new StoryGallerySectionInput(trim((string) ($section->title ?? '')), new StoryGalleryImageInput($content->galleryImage1, $content->galleryImage1Alt), new StoryGalleryImageInput($content->galleryImage2, $content->galleryImage2Alt), new StoryGalleryImageInput($content->galleryImage3, $content->galleryImage3Alt));
    }

    /**
     * @param array<string, PageSection> $sections
     */
    public function apply(array $sections, StoryDetailPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero'], $input->hero, $store);
        $this->applyInfoPanels($sections['story_info_panels'], $input->infoPanels);
        $this->applyHighlights($sections['story_highlights'], $input->highlights, $store);
        $this->applyMediaSchedule($sections['story_media_schedule'], $input->mediaSchedule, $store);
        $this->applyGallery($sections['gallery'], $input->gallery, $store);
    }

    private function applyHero(PageSection $section, StoryHeroSectionInput $input, callable $store): void
    {
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
        $section->content = $this->json(['backLabel' => $input->backLabel, 'paragraphOne' => $input->paragraphOne, 'paragraphTwo' => $input->paragraphTwo, 'paragraphThree' => $input->paragraphThree, 'imageCaption' => $input->imageCaption, 'reserveLabel' => $input->reserveLabel, 'imageAlt' => $input->imageAlt]);
    }

    private function applyInfoPanels(PageSection $section, StoryInfoPanelsSectionInput $input): void
    {
        $section->content = $this->json(['leftInfoTitle' => $input->leftInfoTitle, 'leftInfoBody' => $input->leftInfoBody, 'leftInfoNote' => $input->leftInfoNote, 'rightInfoTitle' => $input->rightInfoTitle, 'rightInfoBody' => $input->rightInfoBody]);
    }

    private function applyHighlights(PageSection $section, StoryHighlightsSectionInput $input, callable $store): void
    {
        $section->content = $this->json(['highlightsTitle' => $input->highlightsTitle, 'highlight1Title' => $input->cardOne->title, 'highlight1Body' => $input->cardOne->body, 'highlight1Image' => $store($input->cardOne->imageUrl, $input->cardOne->imageUpload), 'highlight2Title' => $input->cardTwo->title, 'highlight2Body' => $input->cardTwo->body, 'highlight2Image' => $store($input->cardTwo->imageUrl, $input->cardTwo->imageUpload), 'highlight3Title' => $input->cardThree->title, 'highlight3Body' => $input->cardThree->body, 'highlight3Image' => $store($input->cardThree->imageUrl, $input->cardThree->imageUpload)]);
    }

    private function applyMediaSchedule(PageSection $section, StoryMediaScheduleSectionInput $input, callable $store): void
    {
        $section->content = $this->json(['mediaLeftTitle' => $input->mediaLeftTitle, 'mediaLeftImage' => $store($input->mediaLeftImage, $input->mediaLeftImageUpload), 'mediaLeftImageAlt' => $input->mediaLeftImageAlt, 'previewVideo' => $input->previewVideo, 'previewTitle' => $input->previewTitle, 'previewMeta' => $input->previewMeta, 'previewTipPrimary' => $input->previewTipPrimary, 'previewTipSecondary' => $input->previewTipSecondary, 'mediaRightTitle' => $input->mediaRightTitle, 'scheduleIntro' => $input->scheduleIntro, 'scheduleNote' => $input->scheduleNote, 'scheduleDayLabel' => $input->scheduleDayLabel, 'scheduleTimeLabel' => $input->scheduleTimeLabel, 'scheduleShowLabel' => $input->scheduleShowLabel, 'scheduleLanguageLabel' => $input->scheduleLanguageLabel, 'schedulePriceLabel' => $input->schedulePriceLabel, 'scheduleActionLabel' => $input->scheduleActionLabel]);
    }

    private function applyGallery(PageSection $section, StoryGallerySectionInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->json(['galleryImage1' => $store($input->imageOne->imageUrl, $input->imageOne->imageUpload), 'galleryImage1Alt' => $input->imageOne->altText, 'galleryImage2' => $store($input->imageTwo->imageUrl, $input->imageTwo->imageUpload), 'galleryImage2Alt' => $input->imageTwo->altText, 'galleryImage3' => $store($input->imageThree->imageUrl, $input->imageThree->imageUpload), 'galleryImage3Alt' => $input->imageThree->altText]);
    }

    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
