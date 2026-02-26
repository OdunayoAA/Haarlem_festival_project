<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Models\StoryCardsUpdate;
use App\Models\StoryDetailContentUpdate;
use App\Models\StoryDetailGalleryItemUpdate;
use App\Models\StoryDetailGalleryUpdate;
use App\Models\StoryDetailHighlightUpdate;
use App\Models\StoryDetailHighlightsUpdate;
use App\Models\StoryFieldUpdate;
use App\Models\StoryCardUpdate;
use App\Models\Story;
use App\Models\StoryTextFieldUpdate;
use App\Models\StoryUpload;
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

            $formMode = (string)($_POST['form_mode'] ?? 'single_field');

            if ($formMode === 'story_cards') {
                $this->storyService->updateStoryCards($this->buildStoryCardsUpdate($_POST, $_FILES));
            } elseif ($formMode === 'detail_content') {
                $this->storyService->updateDetailContent($this->buildDetailContentUpdate($_POST, $_FILES));
            } elseif ($formMode === 'detail_highlights') {
                $this->storyService->updateDetailHighlights($this->buildDetailHighlightsUpdate($_POST, $_FILES));
            } elseif ($formMode === 'detail_gallery') {
                $this->storyService->updateDetailGallery($this->buildDetailGalleryUpdate($_POST, $_FILES));
            } else {
                $this->storyService->updateTextField($this->buildTextFieldUpdate($_POST));
            }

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
        return $this->storyService->getStoryContent();
    }

    private function buildTextFieldUpdate(array $postData): StoryTextFieldUpdate
    {
        return new StoryTextFieldUpdate(
            (string)($postData['section_key'] ?? ''),
            (string)($postData['field_key'] ?? ''),
            (string)($postData['field_value'] ?? ''),
            isset($postData['field_label']) ? (string)$postData['field_label'] : null
        );
    }

    private function buildStoryCardsUpdate(array $postData, array $fileData): StoryCardsUpdate
    {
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
            $cards[] = new StoryCardUpdate(
                (string)($titles[$index] ?? ''),
                (string)($metaValues[$index] ?? ''),
                (string)($priceValues[$index] ?? ''),
                (string)($timeValues[$index] ?? ''),
                (string)($locationValues[$index] ?? ''),
                (string)($hrefValues[$index] ?? '/events/stories/detail'),
                (string)($currentImages[$index] ?? ''),
                $uploads[$index] ?? null
            );
        }

        return new StoryCardsUpdate($cards);
    }

    private function buildDetailContentUpdate(array $postData, array $fileData): StoryDetailContentUpdate
    {
        $fieldMap = [
            ['input' => 'detail_back_label', 'section' => 'detail_top', 'field' => 'back_label', 'label' => 'Detail back label'],
            ['input' => 'detail_back_href', 'section' => 'detail_top', 'field' => 'back_href', 'label' => 'Detail back href'],
            ['input' => 'detail_title', 'section' => 'detail_top', 'field' => 'title', 'label' => 'Detail hero title'],
            ['input' => 'detail_paragraph_one', 'section' => 'detail_top', 'field' => 'paragraph_one', 'label' => 'Detail paragraph one'],
            ['input' => 'detail_paragraph_two', 'section' => 'detail_top', 'field' => 'paragraph_two', 'label' => 'Detail paragraph two'],
            ['input' => 'detail_paragraph_three', 'section' => 'detail_top', 'field' => 'paragraph_three', 'label' => 'Detail paragraph three'],
            ['input' => 'detail_image_url', 'section' => 'detail_top', 'field' => 'image_url', 'label' => 'Detail hero image URL'],
            ['input' => 'detail_image_caption', 'section' => 'detail_top', 'field' => 'image_caption', 'label' => 'Detail hero image caption'],
            ['input' => 'detail_reserve_label', 'section' => 'detail_top', 'field' => 'reserve_label', 'label' => 'Detail reserve button label'],
            ['input' => 'detail_reserve_href', 'section' => 'detail_top', 'field' => 'reserve_href', 'label' => 'Detail reserve button href'],
            ['input' => 'detail_info_left_title', 'section' => 'detail_info_left', 'field' => 'title', 'label' => 'Detail left info title'],
            ['input' => 'detail_info_left_body', 'section' => 'detail_info_left', 'field' => 'body', 'label' => 'Detail left info body'],
            ['input' => 'detail_info_left_note', 'section' => 'detail_info_left', 'field' => 'note', 'label' => 'Detail left info note'],
            ['input' => 'detail_info_right_title', 'section' => 'detail_info_right', 'field' => 'title', 'label' => 'Detail right info title'],
            ['input' => 'detail_info_right_body', 'section' => 'detail_info_right', 'field' => 'body', 'label' => 'Detail right info body'],
            ['input' => 'detail_highlights_title', 'section' => 'detail_general', 'field' => 'highlights_title', 'label' => 'Detail highlights title'],
            ['input' => 'detail_media_left_image', 'section' => 'detail_media', 'field' => 'left_image_url', 'label' => 'Detail media left image'],
            ['input' => 'detail_media_left_caption', 'section' => 'detail_media', 'field' => 'left_image_caption', 'label' => 'Detail media left caption'],
            ['input' => 'detail_media_right_image', 'section' => 'detail_media', 'field' => 'right_image_url', 'label' => 'Detail media right image'],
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
            $fields[] = new StoryFieldUpdate(
                (string)$mapping['section'],
                (string)$mapping['field'],
                (string)$mapping['label'],
                isset($postData[$mapping['input']]) ? trim((string)$postData[$mapping['input']]) : ''
            );
        }

        return new StoryDetailContentUpdate(
            $fields,
            $this->singleUpload($fileData['detail_image_file'] ?? null),
            $this->singleUpload($fileData['detail_media_left_image_file'] ?? null),
            $this->singleUpload($fileData['detail_media_right_image_file'] ?? null)
        );
    }

    private function buildDetailHighlightsUpdate(array $postData, array $fileData): StoryDetailHighlightsUpdate
    {
        $titles = $this->stringList($postData['detail_highlight_title'] ?? null);
        $bodies = $this->stringList($postData['detail_highlight_body'] ?? null);
        $images = $this->stringList($postData['detail_highlight_image'] ?? null);
        $uploads = $this->uploadList($fileData['detail_highlight_image_file'] ?? null);

        $rowCount = max(count($titles), count($bodies), count($images), count($uploads));
        $items = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $items[] = new StoryDetailHighlightUpdate(
                (string)($titles[$index] ?? ''),
                (string)($bodies[$index] ?? ''),
                (string)($images[$index] ?? ''),
                $uploads[$index] ?? null
            );
        }

        return new StoryDetailHighlightsUpdate($items);
    }

    private function buildDetailGalleryUpdate(array $postData, array $fileData): StoryDetailGalleryUpdate
    {
        $images = $this->stringList($postData['detail_gallery_image'] ?? null);
        $captions = $this->stringList($postData['detail_gallery_caption'] ?? null);
        $uploads = $this->uploadList($fileData['detail_gallery_image_file'] ?? null);

        $rowCount = max(count($images), count($captions), count($uploads));
        $items = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $items[] = new StoryDetailGalleryItemUpdate(
                (string)($images[$index] ?? ''),
                (string)($captions[$index] ?? ''),
                $uploads[$index] ?? null
            );
        }

        return new StoryDetailGalleryUpdate($items);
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
            (string)($value['tmp_name'] ?? '')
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
                (string)($tmpNames[$index] ?? '')
            );
        }

        return $uploads;
    }
}
