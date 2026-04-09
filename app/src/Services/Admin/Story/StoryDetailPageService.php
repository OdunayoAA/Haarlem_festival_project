<?php

namespace App\Services\Admin\Story;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Admin\Story\StoryDetailPageInput;
use App\Models\Admin\Story\StoryDetailPageState;
use App\Models\Admin\Story\StoryGalleryImageInput;
use App\Models\Admin\Story\StoryGallerySectionInput;
use App\Models\Admin\Story\StoryHeroSectionInput;
use App\Models\Admin\Story\StoryHighlightCardInput;
use App\Models\Admin\Story\StoryHighlightsSectionInput;
use App\Models\Admin\Story\StoryInfoPanelsSectionInput;
use App\Models\Admin\Story\StoryMediaScheduleSectionInput;
use App\Models\Database\Event\Event;
use App\Models\Database\Content\Page;
use App\Models\Public\Page\StoryDetailGalleryContent;
use App\Models\Public\Page\StoryDetailHeroContent;
use App\Models\Public\Page\StoryDetailHighlightsContent;
use App\Models\Public\Page\StoryDetailInfoPanelsContent;
use App\Models\Public\Page\StoryDetailMediaScheduleContent;
use App\Models\Database\Content\PageSection;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class StoryDetailPageService implements IStoryDetailPageService
{
    public static function createDefault(): self
    {
        return new self(new EventRepository(), new PageRepository(), new PageSectionRepository());
    }

    public function __construct(
        private IEventRepository $eventRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Get: Loads one Story detail page using the real public payload fields. //
    public function getState(int $eventId): StoryDetailPageState
    {
        [$event, $page, $sections] = $this->loadDetailContext($eventId);
        return new StoryDetailPageState($eventId, $event->title, (string) ($page->slug ?? ''), $this->mapStoredSectionsToInput($sections));
    }

    // Post: Updates one Story detail page using the real public payload fields. //
    public function update(int $eventId, array $post, array $files): StoryDetailPageState
    {
        [,, $sections] = $this->loadDetailContext($eventId);
        $this->persistDetailSections($sections, $this->mapRequestToInput($post, $files, $this->mapStoredSectionsToInput($sections)));
        return $this->getState($eventId);
    }

    // Loads the event, page, and fixed Story detail sections. //
    private function loadDetailContext(int $eventId): array
    {
        $event = $this->loadEventOrFail($eventId);
        $page = $this->loadDetailPageOrFail($eventId);
        return [$event, $page, $this->loadRequiredSectionsByType((int) $page->id)];
    }

    // Loads one Story event or fails. //
    private function loadEventOrFail(int $eventId): Event
    {
        $event = $this->eventRepository->findById($eventId);
        if ($event === null) {
            throw new NotFoundException('The selected Story event could not be found.');
        }
        return $event;
    }

    // Loads the linked Story detail page or fails. //
    private function loadDetailPageOrFail(int $eventId): Page
    {
        $page = $this->pageRepository->findByEventId($eventId);
        if ($page === null || $page->pageDefinitionCode !== 'detail-stories-event') {
            throw new ConflictException('The selected Story event is missing its fixed detail page.');
        }
        return $page;
    }

    // Loads the fixed Story detail section map or fails. //
    private function loadRequiredSectionsByType(int $pageId): array
    {
        $map = [];
        foreach ($this->pageSectionRepository->findByPageId($pageId) as $section) {
            $map[$section->sectionType] = $section;
        }
        foreach (['hero', 'story_info_panels', 'story_highlights', 'story_media_schedule', 'gallery'] as $type) {
            if (!isset($map[$type])) {
                throw new ConflictException('The Story detail page is missing the ' . $type . ' section.');
            }
        }
        return $map;
    }

    // Maps the stored Story sections into the typed editor input. //
    private function mapStoredSectionsToInput(array $sections): StoryDetailPageInput
    {
        return new StoryDetailPageInput($this->hero($sections['hero']), $this->infoPanels($sections['story_info_panels']), $this->highlights($sections['story_highlights']), $this->mediaSchedule($sections['story_media_schedule']), $this->gallery($sections['gallery']));
    }

    // Maps the submitted request into the typed Story detail input. //
    private function mapRequestToInput(array $post, array $files, StoryDetailPageInput $fallback): StoryDetailPageInput
    {
        return new StoryDetailPageInput($this->requestHero($post, $files, $fallback->hero), $this->requestInfoPanels($post, $fallback->infoPanels), $this->requestHighlights($post, $files, $fallback->highlights), $this->requestMediaSchedule($post, $files, $fallback->mediaSchedule), $this->requestGallery($post, $files, $fallback->gallery));
    }

    // Stores the submitted Story detail input back onto the fixed section rows. //
    private function persistDetailSections(array $sections, StoryDetailPageInput $input): void
    {
        $this->saveHero($sections['hero'], $input->hero);
        $this->saveInfoPanels($sections['story_info_panels'], $input->infoPanels);
        $this->saveHighlights($sections['story_highlights'], $input->highlights);
        $this->saveMediaSchedule($sections['story_media_schedule'], $input->mediaSchedule);
        $this->saveGallery($sections['gallery'], $input->gallery);
    }

    // Maps the stored hero section into typed editor fields. //
    private function hero(PageSection $section): StoryHeroSectionInput
    {
        $content = StoryDetailHeroContent::fromPayload($this->payload($section->content));
        return new StoryHeroSectionInput((int) $section->id, (string) ($section->imageUrl ?? ''), $content->backLabel, $content->paragraphOne, $content->paragraphTwo, $content->paragraphThree, $content->imageCaption, $content->reserveLabel, $content->imageAlt);
    }

    // Maps the stored info-panels section into typed editor fields. //
    private function infoPanels(PageSection $section): StoryInfoPanelsSectionInput
    {
        $content = StoryDetailInfoPanelsContent::fromPayload($this->payload($section->content));
        return new StoryInfoPanelsSectionInput((int) $section->id, $content->leftInfoTitle, $content->leftInfoBody, $content->leftInfoNote, $content->rightInfoTitle, $content->rightInfoBody);
    }

    // Maps the stored highlights section into typed editor fields. //
    private function highlights(PageSection $section): StoryHighlightsSectionInput
    {
        $content = StoryDetailHighlightsContent::fromPayload($this->payload($section->content));
        return new StoryHighlightsSectionInput((int) $section->id, $content->highlightsTitle, new StoryHighlightCardInput($content->highlight1Title, $content->highlight1Body, $content->highlight1Image), new StoryHighlightCardInput($content->highlight2Title, $content->highlight2Body, $content->highlight2Image), new StoryHighlightCardInput($content->highlight3Title, $content->highlight3Body, $content->highlight3Image));
    }

    // Maps the stored media-schedule section into typed editor fields. //
    private function mediaSchedule(PageSection $section): StoryMediaScheduleSectionInput
    {
        $content = StoryDetailMediaScheduleContent::fromPayload($this->payload($section->content));
        return new StoryMediaScheduleSectionInput((int) $section->id, $content->mediaLeftTitle, $content->mediaLeftImage, $content->mediaLeftImageAlt, $content->previewVideo, $content->previewTitle, $content->previewMeta, $content->previewTipPrimary, $content->previewTipSecondary, $content->mediaRightTitle, $content->scheduleIntro, $content->scheduleNote, $content->scheduleDayLabel, $content->scheduleTimeLabel, $content->scheduleShowLabel, $content->scheduleLanguageLabel, $content->schedulePriceLabel, $content->scheduleActionLabel);
    }

    // Maps the stored gallery section into typed editor fields. //
    private function gallery(PageSection $section): StoryGallerySectionInput
    {
        $content = StoryDetailGalleryContent::fromPayload($this->payload($section->content));
        return new StoryGallerySectionInput((int) $section->id, trim((string) ($section->title ?? '')), new StoryGalleryImageInput($content->galleryImage1, $content->galleryImage1Alt), new StoryGalleryImageInput($content->galleryImage2, $content->galleryImage2Alt), new StoryGalleryImageInput($content->galleryImage3, $content->galleryImage3Alt));
    }

    // Maps the submitted hero fields into typed editor input. //
    private function requestHero(array $post, array $files, StoryHeroSectionInput $fallback): StoryHeroSectionInput
    {
        return new StoryHeroSectionInput($fallback->sectionId, trim((string) ($post['hero_image_url'] ?? $fallback->imageUrl)), trim((string) ($post['hero_back_label'] ?? '')), trim((string) ($post['hero_paragraph_one'] ?? '')), trim((string) ($post['hero_paragraph_two'] ?? '')), trim((string) ($post['hero_paragraph_three'] ?? '')), trim((string) ($post['hero_image_caption'] ?? '')), trim((string) ($post['hero_reserve_label'] ?? '')), trim((string) ($post['hero_image_alt'] ?? '')), $this->upload($files, 'hero_image_upload'));
    }

    // Maps the submitted info-panel fields into typed editor input. //
    private function requestInfoPanels(array $post, StoryInfoPanelsSectionInput $fallback): StoryInfoPanelsSectionInput
    {
        return new StoryInfoPanelsSectionInput($fallback->sectionId, trim((string) ($post['left_info_title'] ?? '')), trim((string) ($post['left_info_body'] ?? '')), trim((string) ($post['left_info_note'] ?? '')), trim((string) ($post['right_info_title'] ?? '')), trim((string) ($post['right_info_body'] ?? '')));
    }

    // Maps the submitted highlights fields into typed editor input. //
    private function requestHighlights(array $post, array $files, StoryHighlightsSectionInput $fallback): StoryHighlightsSectionInput
    {
        return new StoryHighlightsSectionInput($fallback->sectionId, trim((string) ($post['highlights_title'] ?? '')), $this->requestHighlightCard($post, $files, 'highlight1', $fallback->cardOne), $this->requestHighlightCard($post, $files, 'highlight2', $fallback->cardTwo), $this->requestHighlightCard($post, $files, 'highlight3', $fallback->cardThree));
    }

    // Maps one submitted highlight card into typed editor input. //
    private function requestHighlightCard(array $post, array $files, string $prefix, StoryHighlightCardInput $fallback): StoryHighlightCardInput
    {
        return new StoryHighlightCardInput(trim((string) ($post[$prefix . '_title'] ?? '')), trim((string) ($post[$prefix . '_body'] ?? '')), trim((string) ($post[$prefix . '_image_url'] ?? $fallback->imageUrl)), $this->upload($files, $prefix . '_image_upload'));
    }

    // Maps the submitted media-schedule fields into typed editor input. //
    private function requestMediaSchedule(array $post, array $files, StoryMediaScheduleSectionInput $fallback): StoryMediaScheduleSectionInput
    {
        return new StoryMediaScheduleSectionInput($fallback->sectionId, trim((string) ($post['media_left_title'] ?? '')), trim((string) ($post['media_left_image'] ?? $fallback->mediaLeftImage)), trim((string) ($post['media_left_image_alt'] ?? '')), trim((string) ($post['preview_video'] ?? '')), trim((string) ($post['preview_title'] ?? '')), trim((string) ($post['preview_meta'] ?? '')), trim((string) ($post['preview_tip_primary'] ?? '')), trim((string) ($post['preview_tip_secondary'] ?? '')), trim((string) ($post['media_right_title'] ?? '')), trim((string) ($post['schedule_intro'] ?? '')), trim((string) ($post['schedule_note'] ?? '')), trim((string) ($post['schedule_day_label'] ?? '')), trim((string) ($post['schedule_time_label'] ?? '')), trim((string) ($post['schedule_show_label'] ?? '')), trim((string) ($post['schedule_language_label'] ?? '')), trim((string) ($post['schedule_price_label'] ?? '')), trim((string) ($post['schedule_action_label'] ?? '')), $this->upload($files, 'media_left_image_upload'));
    }

    // Maps the submitted gallery fields into typed editor input. //
    private function requestGallery(array $post, array $files, StoryGallerySectionInput $fallback): StoryGallerySectionInput
    {
        return new StoryGallerySectionInput($fallback->sectionId, trim((string) ($post['gallery_title'] ?? '')), $this->requestGalleryImage($post, $files, 'gallery1', $fallback->imageOne), $this->requestGalleryImage($post, $files, 'gallery2', $fallback->imageTwo), $this->requestGalleryImage($post, $files, 'gallery3', $fallback->imageThree));
    }

    // Maps one submitted gallery image into typed editor input. //
    private function requestGalleryImage(array $post, array $files, string $prefix, StoryGalleryImageInput $fallback): StoryGalleryImageInput
    {
        return new StoryGalleryImageInput(trim((string) ($post[$prefix . '_image_url'] ?? $fallback->imageUrl)), trim((string) ($post[$prefix . '_alt'] ?? '')), $this->upload($files, $prefix . '_image_upload'));
    }

    // Saves the hero section row. //
    private function saveHero(PageSection $section, StoryHeroSectionInput $input): void
    {
        $section->image_url = $this->storedImage($input->imageUrl, $input->imageUpload);
        $section->content = $this->json(['backLabel' => $input->backLabel, 'paragraphOne' => $input->paragraphOne, 'paragraphTwo' => $input->paragraphTwo, 'paragraphThree' => $input->paragraphThree, 'imageCaption' => $input->imageCaption, 'reserveLabel' => $input->reserveLabel, 'imageAlt' => $input->imageAlt]);
        $this->pageSectionRepository->update($section);
    }

    // Saves the info-panels section row. //
    private function saveInfoPanels(PageSection $section, StoryInfoPanelsSectionInput $input): void
    {
        $section->content = $this->json(['leftInfoTitle' => $input->leftInfoTitle, 'leftInfoBody' => $input->leftInfoBody, 'leftInfoNote' => $input->leftInfoNote, 'rightInfoTitle' => $input->rightInfoTitle, 'rightInfoBody' => $input->rightInfoBody]);
        $this->pageSectionRepository->update($section);
    }

    // Saves the highlights section row. //
    private function saveHighlights(PageSection $section, StoryHighlightsSectionInput $input): void
    {
        $section->content = $this->json(['highlightsTitle' => $input->highlightsTitle, 'highlight1Title' => $input->cardOne->title, 'highlight1Body' => $input->cardOne->body, 'highlight1Image' => $this->storedImage($input->cardOne->imageUrl, $input->cardOne->imageUpload), 'highlight2Title' => $input->cardTwo->title, 'highlight2Body' => $input->cardTwo->body, 'highlight2Image' => $this->storedImage($input->cardTwo->imageUrl, $input->cardTwo->imageUpload), 'highlight3Title' => $input->cardThree->title, 'highlight3Body' => $input->cardThree->body, 'highlight3Image' => $this->storedImage($input->cardThree->imageUrl, $input->cardThree->imageUpload)]);
        $this->pageSectionRepository->update($section);
    }

    // Saves the media-schedule section row. //
    private function saveMediaSchedule(PageSection $section, StoryMediaScheduleSectionInput $input): void
    {
        $section->content = $this->json(['mediaLeftTitle' => $input->mediaLeftTitle, 'mediaLeftImage' => $this->storedImage($input->mediaLeftImage, $input->mediaLeftImageUpload), 'mediaLeftImageAlt' => $input->mediaLeftImageAlt, 'previewVideo' => $input->previewVideo, 'previewTitle' => $input->previewTitle, 'previewMeta' => $input->previewMeta, 'previewTipPrimary' => $input->previewTipPrimary, 'previewTipSecondary' => $input->previewTipSecondary, 'mediaRightTitle' => $input->mediaRightTitle, 'scheduleIntro' => $input->scheduleIntro, 'scheduleNote' => $input->scheduleNote, 'scheduleDayLabel' => $input->scheduleDayLabel, 'scheduleTimeLabel' => $input->scheduleTimeLabel, 'scheduleShowLabel' => $input->scheduleShowLabel, 'scheduleLanguageLabel' => $input->scheduleLanguageLabel, 'schedulePriceLabel' => $input->schedulePriceLabel, 'scheduleActionLabel' => $input->scheduleActionLabel]);
        $this->pageSectionRepository->update($section);
    }

    // Saves the gallery section row. //
    private function saveGallery(PageSection $section, StoryGallerySectionInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->json(['galleryImage1' => $this->storedImage($input->imageOne->imageUrl, $input->imageOne->imageUpload), 'galleryImage1Alt' => $input->imageOne->altText, 'galleryImage2' => $this->storedImage($input->imageTwo->imageUrl, $input->imageTwo->imageUpload), 'galleryImage2Alt' => $input->imageTwo->altText, 'galleryImage3' => $this->storedImage($input->imageThree->imageUrl, $input->imageThree->imageUpload), 'galleryImage3Alt' => $input->imageThree->altText]);
        $this->pageSectionRepository->update($section);
    }

    // Decodes one stored section payload into an array. //
    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    // Builds one uploaded file from the raw request. //
    private function upload(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile((string) ($files[$field]['name'] ?? ''), (string) ($files[$field]['type'] ?? ''), (string) ($files[$field]['tmp_name'] ?? ''), (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), (int) ($files[$field]['size'] ?? 0));
    }

    // Resolves the stored image path from one current value and optional upload. //
    private function storedImage(string $current, AdminUploadedFile $upload): string
    {
        return $upload->isUploaded() ? $this->moveUpload($upload) : trim($current);
    }

    // Stores one uploaded image in the public uploads folder. //
    private function moveUpload(AdminUploadedFile $file): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
            throw new ValidationException('Only JPG, PNG, GIF, WEBP, and SVG uploads are allowed.');
        }
        $directory = dirname(__DIR__, 3) . '/public/uploads';
        $target = 'story-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
            throw new ValidationException('The uploads folder could not be created.');
        }
        if (!move_uploaded_file($file->temporaryPath, $directory . '/' . $target)) {
            throw new ValidationException('The uploaded image could not be saved.');
        }
        return '/uploads/' . $target;
    }

    // Encodes one payload array for the stored Story detail sections. //
    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    // Converts one form string into a nullable stored column value. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
