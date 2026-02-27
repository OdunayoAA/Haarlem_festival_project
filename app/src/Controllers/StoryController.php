<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Models\Story;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Services\IStoryService;
use App\Services\StoryService;
use App\ViewModels\StoryViewModel;

final class StoryController extends Controller
{
    private IStoryService $storyService;

    // Constructor method: initialize the story service used by this controller.
    public function __construct()
    {
        $this->storyService = StoryService::createDefault();
    }

    // GET method: render the public story homepage with content from the service layer.
    public function index(array $vars = []): void
    {
        $storyContent = $this->storyContent();
        $this->view('events/Story/HomePage', ['vm' => StoryViewModel::forHomePage($storyContent)]);
    }

    // GET method: render the public story detail page with content from the service layer.
    public function detail(array $vars = []): void
    {
        $storyContent = $this->storyContent();
        $this->view('events/Story/DetailPage', ['vm' => StoryViewModel::forDetailPage($storyContent)]);
    }

    // GET method: keep backward compatibility for /admin/story by forwarding to the homepage editor.
    public function editStory(array $vars = []): void
    {
        $this->editStoryHomepage($vars);
    }

    // GET method: render the admin story homepage CMS editor and enforce admin-only access.
    public function editStoryHomepage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyContent();
        $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    // GET method: render the admin story detail-page CMS editor and enforce admin-only access.
    public function editStoryDetailpage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        $storyContent = $this->storyContent();
        $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
    }

    // POST method: process story CMS update requests, delegate update logic to the service layer, and provide user feedback.
    public function updateStory(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);
        $returnTo = $this->resolveReturnToPath();

        try {
            $this->verifyCsrf();

            $this->storyService->updateFromRequest($_POST, $_FILES);
            $this->ok($returnTo, 'Story content updated successfully');
        }
        // catch validation and expected errors to provide user feedback (this includes validation errors from StoryService)
        catch (\Exception $exception) {
            $this->error($exception->getMessage());

            $storyContent = $this->storyContent();
            if ($returnTo === '/admin/story/detailpage') {
                $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
                return;
            }

            $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message
        catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->error('Something went wrong while updating story content. Please try again.');

            $storyContent = $this->storyContent();
            if ($returnTo === '/admin/story/detailpage') {
                $this->view('admin/edit_story_detailpage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
                return;
            }

            $this->view('admin/edit_story_homepage', ['vm' => StoryViewModel::forAdminEdit($storyContent, Csrf::token())]);
        }
    }

    // Helper method: resolve and whitelist the return path after form submit to prevent unsafe redirects.
    private function resolveReturnToPath(): string
    {
        $requestedReturnPath = (string)($_POST['return_to'] ?? '/admin/story/homepage');
        $allowedReturnPaths = ['/admin/story', '/admin/story/homepage', '/admin/story/detailpage'];
        return in_array($requestedReturnPath, $allowedReturnPaths, true)
            ? $requestedReturnPath
            : '/admin/story/homepage';
    }

    // Helper method: verify CSRF token before processing any story CMS update request.
    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }

    // Helper method: load story content from the service so views always receive the latest CMS data.
    private function storyContent(): Story
    {
        /** @var Story $storyContent */
        $storyContent = $this->storyService->getStoryContent();
        return $storyContent;
    }
}
