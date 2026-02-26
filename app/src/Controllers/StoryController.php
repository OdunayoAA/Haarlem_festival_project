<?php

namespace App\Controllers;

use App\Enum\UserRole;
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
        $storyContent = $this->storyService->getStoryContent();
        $this->view('events/Story/HomePage', ['vm' => StoryViewModel::forHomePage($storyContent)]);
    }

    public function detail(array $vars = []): void
    {
        $storyContent = $this->storyService->getStoryContent();
        $this->view('events/Story/DetailPage', ['vm' => StoryViewModel::forDetailPage($storyContent)]);
    }

    public function editStory(array $vars = []): void
    {
        $this->editStoryHomepage($vars);
    }

    public function editStoryHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyService->getStoryContent();
        $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    public function editStoryDetailpage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyService->getStoryContent();
        $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    public function updateStory(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $this->verifyCsrf();

            $formMode = (string)($_POST['form_mode'] ?? 'single_field');

            if ($formMode === 'story_cards') {
                $this->storyService->updateStoryCards($_POST, $_FILES);
            } elseif ($formMode === 'detail_content') {
                $this->storyService->updateDetailContent($_POST, $_FILES);
            } elseif ($formMode === 'detail_highlights') {
                $this->storyService->updateDetailHighlights($_POST, $_FILES);
            } elseif ($formMode === 'detail_gallery') {
                $this->storyService->updateDetailGallery($_POST, $_FILES);
            } else {
                $this->storyService->updateTextField(
                    (string)($_POST['section_key'] ?? ''),
                    (string)($_POST['field_key'] ?? ''),
                    (string)($_POST['field_value'] ?? ''),
                    isset($_POST['field_label']) ? (string)$_POST['field_label'] : null
                );
            }

            $returnTo = $this->resolveReturnToPath();
            $this->ok($returnTo, 'Story content updated successfully');
        } catch (\Throwable $throwable) {
            $this->error($throwable->getMessage());

            $storyContent = $this->storyService->getStoryContent();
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
}