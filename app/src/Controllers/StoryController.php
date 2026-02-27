<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Models\Story;
use App\Dto\StoryUpdatePayload;
use App\Dto\StoryUpload;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Services\IStoryService;
use App\Services\StoryService;
use App\ViewModels\StoryViewModel;

final class StoryController extends Controller
{
    private IStoryService $storyService;

    public function __construct()
    {
        $this->storyService = StoryService::createDefault();
    }

    public function index(array $vars = []): void
    {
        $storyContent = $this->storyContent();
        $this->view('events/Story/HomePage', ['vm' => StoryViewModel::forHomePage($storyContent)]);
    }

    public function detail(array $vars = []): void
    {
        $storyContent = $this->storyContent();
        $this->view('events/Story/DetailPage', ['vm' => StoryViewModel::forDetailPage($storyContent)]);
    }

    public function editStory(array $vars = []): void
    {
        $this->editStoryHomepage($vars);
    }

    public function editStoryHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyContent();
        $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    public function editStoryDetailpage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyContent();
        $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    public function updateStory(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();

            $this->storyService->update($this->buildUpdatePayload($_POST, $_FILES));

            $returnTo = $this->resolveReturnToPath();
            $this->ok($returnTo, 'Story content updated successfully');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getMessage());

            $storyContent = $this->storyContent();
            if ($this->resolveReturnToPath() === '/admin/story/detailpage') {
                $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
                return;
            }

            $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
        }
    }

    private function resolveReturnToPath(): string
    {
        $requestedReturnPath = (string)($_POST['return_to'] ?? '/admin/story/homepage');
        $allowedReturnPaths = ['/admin/story', '/admin/story/homepage', '/admin/story/detailpage'];
        return in_array($requestedReturnPath, $allowedReturnPaths, true)
            ? $requestedReturnPath
            : '/admin/story/homepage';
    }

    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }

    private function storyContent(): Story
    {
        /** @var Story $storyContent */
        $storyContent = $this->storyService->getStoryContent();
        return $storyContent;
    }

    private function buildUpdatePayload(array $postData, array $fileData): StoryUpdatePayload
    {
        $formMode = (string)($postData['form_mode'] ?? StoryUpdatePayload::TYPE_TEXT_FIELD);

        return match ($formMode) {
            'story_cards' => $this->buildStoryCardsUpdate($postData, $fileData),
            'homepage_content' => $this->buildHomepageContentUpdate($postData, $fileData),
            'detail_content' => $this->buildDetailContentUpdate($postData, $fileData),
            'detail_highlights' => $this->buildDetailHighlightsUpdate($postData, $fileData),
            'detail_gallery' => $this->buildDetailGalleryUpdate($postData, $fileData),
            default => $this->buildTextFieldUpdate($postData),
        };
    }

    private function buildTextFieldUpdate(array $postData): StoryUpdatePayload
    {
        return (new StoryUpdatePayload(StoryUpdatePayload::TYPE_TEXT_FIELD))->setField(
            (string)($postData['section_key'] ?? ''),
            (string)($postData['field_key'] ?? ''),
            (string)($postData['field_value'] ?? ''),
            isset($postData['field_label']) ? (string)$postData['field_label'] : null
        );
    }

    private function buildStoryCardsUpdate(array $postData, array $fileData): StoryUpdatePayload
    {
        $payload = new StoryUpdatePayload(StoryUpdatePayload::TYPE_HOMEPAGE_CARDS);

        $titles = $this->stringList($postData['card_title'] ?? null);
        $metaValues = $this->stringList($postData['card_meta'] ?? null);
        $priceValues = $this->stringList($postData['card_price'] ?? null);
        $timeValues = $this->stringList($postData['card_time'] ?? null);
        $locationValues = $this->stringList($postData['card_location'] ?? null);
        $hrefValues = $this->stringList($postData['card_href'] ?? null);
        $currentImages = $this->stringList($postData['card_current_image'] ?? null);
        $uploads = $this->uploadList($fileData['card_image'] ?? null);

        $rowCount = max(
            count($titles),
            count($metaValues),
            count($priceValues),
            count($timeValues),
            count($locationValues),
            count($hrefValues),
            count($currentImages),
            count($uploads)
        );

        $cards = [];
        for ($index = 0; $index < $rowCount; $index++) {
            $uploadKey = 'card_' . $index;
            if (isset($uploads[$index])) {
                $payload->addUpload($uploadKey, $uploads[$index]);
            }

            $cards[] = [
                'title' => (string)($titles[$index] ?? ''),
                'meta' => (string)($metaValues[$index] ?? ''),
                'price' => (string)($priceValues[$index] ?? ''),
                'time' => (string)($timeValues[$index] ?? ''),
                'location' => (string)($locationValues[$index] ?? ''),
                'href' => (string)($hrefValues[$index] ?? '/events/stories/detail'),
                'image' => (string)($currentImages[$index] ?? ''),
                'uploadKey' => $uploadKey,
            ];
        }

        $payload->cards = $cards;
        return $payload;
    }

    private function buildDetailContentUpdate(array $postData, array $fileData): StoryUpdatePayload
    {
        $payload = new StoryUpdatePayload(StoryUpdatePayload::TYPE_DETAIL_CONTENT);

        $fieldMap = [
            ['input' => 'detail_back_label', 'section' => 'detail_top', 'field' => 'back_label', 'label' => 'Detail back label'],
            ['input' => 'detail_back_href', 'section' => 'detail_top', 'field' => 'back_href', 'label' => 'Detail back href'],
            ['input' => 'detail_title', 'section' => 'detail_top', 'field' => 'title', 'label' => 'Detail hero title'],
            ['input' => 'detail_paragraph_one', 'section' => 'detail_top', 'field' => 'paragraph_one', 'label' => 'Detail paragraph one'],
            ['input' => 'detail_paragraph_two', 'section' => 'detail_top', 'field' => 'paragraph_two', 'label' => 'Detail paragraph two'],
            ['input' => 'detail_paragraph_three', 'section' => 'detail_top', 'field' => 'paragraph_three', 'label' => 'Detail paragraph three'],
            ['input' => 'detail_image_caption', 'section' => 'detail_top', 'field' => 'image_caption', 'label' => 'Detail hero image caption'],
            ['input' => 'detail_reserve_label', 'section' => 'detail_top', 'field' => 'reserve_label', 'label' => 'Detail reserve button label'],
            ['input' => 'detail_reserve_href', 'section' => 'detail_top', 'field' => 'reserve_href', 'label' => 'Detail reserve button href'],
            ['input' => 'detail_info_left_title', 'section' => 'detail_info_left', 'field' => 'title', 'label' => 'Detail left info title'],
            ['input' => 'detail_info_left_body', 'section' => 'detail_info_left', 'field' => 'body', 'label' => 'Detail left info body'],
            ['input' => 'detail_info_left_note', 'section' => 'detail_info_left', 'field' => 'note', 'label' => 'Detail left info note'],
            ['input' => 'detail_info_right_title', 'section' => 'detail_info_right', 'field' => 'title', 'label' => 'Detail right info title'],
            ['input' => 'detail_info_right_body', 'section' => 'detail_info_right', 'field' => 'body', 'label' => 'Detail right info body'],
            ['input' => 'detail_highlights_title', 'section' => 'detail_general', 'field' => 'highlights_title', 'label' => 'Detail highlights title'],
            ['input' => 'detail_media_left_caption', 'section' => 'detail_media', 'field' => 'left_image_caption', 'label' => 'Detail media left caption'],
            ['input' => 'detail_media_right_caption', 'section' => 'detail_media', 'field' => 'right_image_caption', 'label' => 'Detail media right caption'],
            ['input' => 'detail_preview_title', 'section' => 'detail_media', 'field' => 'preview_title', 'label' => 'Detail preview title'],
            ['input' => 'detail_preview_meta', 'section' => 'detail_media', 'field' => 'preview_meta', 'label' => 'Detail preview meta'],
            ['input' => 'detail_preview_tip_primary', 'section' => 'detail_media', 'field' => 'preview_tip_primary', 'label' => 'Detail preview tip primary'],
            ['input' => 'detail_preview_tip_secondary', 'section' => 'detail_media', 'field' => 'preview_tip_secondary', 'label' => 'Detail preview tip secondary'],
            ['input' => 'detail_schedule_intro', 'section' => 'detail_media', 'field' => 'schedule_intro', 'label' => 'Detail schedule intro'],
            ['input' => 'detail_schedule_day', 'section' => 'detail_media', 'field' => 'schedule_day', 'label' => 'Detail schedule day'],
            ['input' => 'detail_schedule_time', 'section' => 'detail_media', 'field' => 'schedule_time', 'label' => 'Detail schedule time'],
            ['input' => 'detail_schedule_show', 'section' => 'detail_media', 'field' => 'schedule_show', 'label' => 'Detail schedule show'],
            ['input' => 'detail_schedule_lang', 'section' => 'detail_media', 'field' => 'schedule_lang', 'label' => 'Detail schedule language'],
            ['input' => 'detail_schedule_price', 'section' => 'detail_media', 'field' => 'schedule_price', 'label' => 'Detail schedule price'],
            ['input' => 'detail_schedule_note', 'section' => 'detail_media', 'field' => 'schedule_note', 'label' => 'Detail schedule note'],
            ['input' => 'detail_gallery_title', 'section' => 'detail_general', 'field' => 'gallery_title', 'label' => 'Detail gallery title'],
        ];

        $fields = [];
        foreach ($fieldMap as $mapping) {
            $fields[] = [
                'sectionKey' => (string)$mapping['section'],
                'fieldKey' => (string)$mapping['field'],
                'fieldLabel' => (string)$mapping['label'],
                'value' => isset($postData[$mapping['input']]) ? trim((string)$postData[$mapping['input']]) : '',
            ];
        }

        $payload->fields = $fields;

        $detailImage = $this->singleUpload($fileData['detail_image_file'] ?? null);
        if ($detailImage !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_DETAIL_HERO, $detailImage);
        }

        $detailMediaLeft = $this->singleUpload($fileData['detail_media_left_image_file'] ?? null);
        if ($detailMediaLeft !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_DETAIL_MEDIA_LEFT, $detailMediaLeft);
        }

        $detailMediaRight = $this->singleUpload($fileData['detail_media_right_image_file'] ?? null);
        if ($detailMediaRight !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_DETAIL_MEDIA_RIGHT, $detailMediaRight);
        }

        return $payload;
    }

    private function buildDetailHighlightsUpdate(array $postData, array $fileData): StoryUpdatePayload
    {
        $payload = new StoryUpdatePayload(StoryUpdatePayload::TYPE_DETAIL_HIGHLIGHTS);

        $titles = $this->stringList($postData['detail_highlight_title'] ?? null);
        $bodies = $this->stringList($postData['detail_highlight_body'] ?? null);
        $images = $this->stringList($postData['detail_highlight_current_image'] ?? null);
        $uploads = $this->uploadList($fileData['detail_highlight_image_file'] ?? null);

        $rowCount = max(count($titles), count($bodies), count($images), count($uploads));
        $items = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $uploadKey = 'highlight_' . $index;
            if (isset($uploads[$index])) {
                $payload->addUpload($uploadKey, $uploads[$index]);
            }

            $items[] = [
                'title' => (string)($titles[$index] ?? ''),
                'body' => (string)($bodies[$index] ?? ''),
                'image' => (string)($images[$index] ?? ''),
                'uploadKey' => $uploadKey,
            ];
        }

        $payload->highlights = $items;
        return $payload;
    }

    private function buildDetailGalleryUpdate(array $postData, array $fileData): StoryUpdatePayload
    {
        $payload = new StoryUpdatePayload(StoryUpdatePayload::TYPE_DETAIL_GALLERY);

        $images = $this->stringList($postData['detail_gallery_current_image'] ?? null);
        $captions = $this->stringList($postData['detail_gallery_caption'] ?? null);
        $uploads = $this->uploadList($fileData['detail_gallery_image_file'] ?? null);

        $rowCount = max(count($images), count($captions), count($uploads));
        $items = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $uploadKey = 'gallery_' . $index;
            if (isset($uploads[$index])) {
                $payload->addUpload($uploadKey, $uploads[$index]);
            }

            $items[] = [
                'image' => (string)($images[$index] ?? ''),
                'caption' => (string)($captions[$index] ?? ''),
                'uploadKey' => $uploadKey,
            ];
        }

        $payload->gallery = $items;
        return $payload;
    }

    private function buildHomepageContentUpdate(array $postData, array $fileData): StoryUpdatePayload
    {
        $payload = new StoryUpdatePayload(StoryUpdatePayload::TYPE_HOMEPAGE_CONTENT);

        $fieldMap = [
            ['input' => 'hero_eyebrow', 'section' => 'hero', 'field' => 'eyebrow', 'label' => 'Hero eyebrow'],
            ['input' => 'hero_title', 'section' => 'hero', 'field' => 'title', 'label' => 'Hero title'],
            ['input' => 'hero_subline', 'section' => 'hero', 'field' => 'subline', 'label' => 'Hero subline'],
            ['input' => 'hero_subtitle', 'section' => 'hero', 'field' => 'subtitle', 'label' => 'Hero subtitle'],

            ['input' => 'about_chip_label', 'section' => 'about', 'field' => 'chip_label', 'label' => 'About chip label'],
            ['input' => 'about_title', 'section' => 'about', 'field' => 'title', 'label' => 'About title'],
            ['input' => 'about_paragraph_one', 'section' => 'about', 'field' => 'paragraph_one', 'label' => 'About paragraph one'],
            ['input' => 'about_paragraph_two', 'section' => 'about', 'field' => 'paragraph_two', 'label' => 'About paragraph two'],
            ['input' => 'about_main_image_caption', 'section' => 'about', 'field' => 'main_image_caption', 'label' => 'About main image caption'],
            ['input' => 'about_button_label', 'section' => 'about', 'field' => 'button_label', 'label' => 'About button label'],
            ['input' => 'about_button_href', 'section' => 'about', 'field' => 'button_href', 'label' => 'About button href'],
            ['input' => 'about_secondary_button_label', 'section' => 'about', 'field' => 'secondary_button_label', 'label' => 'About secondary button label'],
            ['input' => 'about_secondary_button_href', 'section' => 'about', 'field' => 'secondary_button_href', 'label' => 'About secondary button href'],
            ['input' => 'about_expect_title', 'section' => 'about', 'field' => 'expect_title', 'label' => 'About expect title'],
            ['input' => 'about_expect_body', 'section' => 'about', 'field' => 'expect_body', 'label' => 'About expect body'],
            ['input' => 'about_budget_title', 'section' => 'about', 'field' => 'budget_title', 'label' => 'About budget title'],
            ['input' => 'about_budget_body', 'section' => 'about', 'field' => 'budget_body', 'label' => 'About budget body'],

            ['input' => 'highlights_title', 'section' => 'highlights', 'field' => 'title', 'label' => 'Highlights title'],
            ['input' => 'highlights_filters_label', 'section' => 'highlights', 'field' => 'filters_label', 'label' => 'Highlights filters label'],
            ['input' => 'highlights_filters_csv', 'section' => 'highlights', 'field' => 'filters_csv', 'label' => 'Highlights filters CSV'],

            ['input' => 'promo_title', 'section' => 'promo', 'field' => 'title', 'label' => 'Promo title'],
            ['input' => 'promo_body', 'section' => 'promo', 'field' => 'body', 'label' => 'Promo body'],
            ['input' => 'promo_button_label', 'section' => 'promo', 'field' => 'button_label', 'label' => 'Promo button label'],
            ['input' => 'promo_button_href', 'section' => 'promo', 'field' => 'button_href', 'label' => 'Promo button href'],
        ];

        $fields = [];
        foreach ($fieldMap as $mapping) {
            if (!array_key_exists($mapping['input'], $postData)) {
                continue;
            }

            $fields[] = [
                'sectionKey' => (string)$mapping['section'],
                'fieldKey' => (string)$mapping['field'],
                'fieldLabel' => (string)$mapping['label'],
                'value' => trim((string)$postData[$mapping['input']]),
            ];
        }

        $payload->fields = $fields;

        $heroBackground = $this->singleUpload($fileData['hero_background_image_file'] ?? null);
        if ($heroBackground !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_HERO_BACKGROUND, $heroBackground);
        }

        $aboutMain = $this->singleUpload($fileData['about_main_image_file'] ?? null);
        if ($aboutMain !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_ABOUT_MAIN, $aboutMain);
        }

        $aboutGallery1 = $this->singleUpload($fileData['about_gallery_image_1_file'] ?? null);
        if ($aboutGallery1 !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_1, $aboutGallery1);
        }

        $aboutGallery2 = $this->singleUpload($fileData['about_gallery_image_2_file'] ?? null);
        if ($aboutGallery2 !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_2, $aboutGallery2);
        }

        $aboutGallery3 = $this->singleUpload($fileData['about_gallery_image_3_file'] ?? null);
        if ($aboutGallery3 !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_3, $aboutGallery3);
        }

        $aboutGallery4 = $this->singleUpload($fileData['about_gallery_image_4_file'] ?? null);
        if ($aboutGallery4 !== null) {
            $payload->addUpload(StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_4, $aboutGallery4);
        }

        return $payload;
    }

    /** @return list<string> */
    private function stringList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        return array_map(static fn(mixed $item): string => (string)$item, array_values($value));
    }

    private function singleUpload(mixed $value): ?StoryUpload
    {
        if (!is_array($value)) {
            return null;
        }

        return new StoryUpload(
            (int)($value['error'] ?? UPLOAD_ERR_NO_FILE),
            (int)($value['size'] ?? 0),
            (string)($value['tmp_name'] ?? ''),
            (string)($value['name'] ?? ''),
            (string)($value['type'] ?? '')
        );
    }

    /** @return list<StoryUpload> */
    private function uploadList(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }

        $errors = isset($value['error']) && is_array($value['error']) ? array_values($value['error']) : [];
        $sizes = isset($value['size']) && is_array($value['size']) ? array_values($value['size']) : [];
        $tmpNames = isset($value['tmp_name']) && is_array($value['tmp_name']) ? array_values($value['tmp_name']) : [];

        $rowCount = max(count($errors), count($sizes), count($tmpNames));
        $uploads = [];
        for ($index = 0; $index < $rowCount; $index++) {
            $uploads[] = new StoryUpload(
                (int)($errors[$index] ?? UPLOAD_ERR_NO_FILE),
                (int)($sizes[$index] ?? 0),
                (string)($tmpNames[$index] ?? ''),
                isset($value['name']) && is_array($value['name']) ? (string)($value['name'][$index] ?? '') : '',
                isset($value['type']) && is_array($value['type']) ? (string)($value['type'][$index] ?? '') : ''
            );
        }

        return $uploads;
    }
}
