<?php

namespace App\Controllers;

use App\Enum\UserRole;
use App\Framework\Controller;
use App\Framework\Csrf;
use App\Mappers\StoryRequestMapper;
use App\Services\Cms\IStoryCmsService;
use App\Services\Cms\StoryCmsService;
use App\Services\ImageUploadService;
use App\Services\IStoryService;
use App\Services\StoryService;
use App\ViewModels\Admin\StoryAdminDetailViewModel;
use App\ViewModels\Admin\StoryAdminHomepageViewModel;
use App\ViewModels\Story\StoryLandingPageViewModel;

final class StoryController extends Controller
{
    private IStoryService $storyService;
    private IStoryCmsService $storyCmsService;
    private StoryRequestMapper $storyRequestMapper;

    // Constructor method: initialize the story service used by this controller.
    public function __construct()
    {
        $this->storyService = StoryService::createDefault();
        $this->storyCmsService = StoryCmsService::createDefault();
        $this->storyRequestMapper = new StoryRequestMapper(new ImageUploadService());
    }

    // GET method: render the public story homepage with content from the service layer.
    public function index(array $vars = []): void
    {
        try {
            $this->view('events/Story/HomePage', ['vm' => $this->buildLandingPageViewModel()]);
        } catch (\Exception $exception) {
            $this->renderInternalError($this->toPublicErrorMessage($exception->getMessage(), 'Unable to load story page right now. Please try again.'));
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->renderInternalError('Unable to load story page right now. Please try again.');
        }
    }

    // GET method: render the public story detail page with content from the service layer.
    public function detail(array $vars = []): void
    {
        try {
            $slug = trim((string)($vars['slug'] ?? ''));

            if ($slug === '') {
                $slug = $this->resolveDefaultPublicDetailSlug();
                if ($slug === '') {
                    $this->renderNotFound('Story not found');
                    return;
                }

                header('Location: /events/stories/' . rawurlencode($slug));
                exit;
            }

            $detailViewModel = $this->storyService->getDetailPageBySlug($slug);
            if ($detailViewModel === null) {
                $this->renderNotFound('Story not found');
                return;
            }

            $this->view('events/Story/DetailPage', ['vm' => $detailViewModel]);
        } catch (\Exception $exception) {
            $this->renderInternalError($this->toPublicErrorMessage($exception->getMessage(), 'Unable to load story detail right now. Please try again.'));
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->renderInternalError('Unable to load story detail right now. Please try again.');
        }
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

        try {
            $this->view('admin/edit_story_homepage', ['vm' => $this->buildAdminHomepageViewModel()]);
        } catch (\Exception $exception) {
            $this->renderInternalError($this->toPublicErrorMessage($exception->getMessage(), 'Unable to load story homepage editor right now. Please try again.'));
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->renderInternalError('Unable to load story homepage editor right now. Please try again.');
        }
    }

    // GET method: render the admin story detail-page CMS editor and enforce admin-only access.
    public function editStoryDetailpage(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);

        try {
            $eventId = $this->resolveEventId($vars);
            if ($eventId <= 0) {
                $eventId = $this->resolveDefaultDetailEventId();
                if ($eventId <= 0) {
                    $this->renderBadRequest('Missing story event id');
                    return;
                }

                header('Location: /admin/story/detailpage/' . $eventId);
                exit;
                return;
            }

            $this->view('admin/edit_story_detailpage', ['vm' => $this->buildAdminDetailViewModel($eventId)]);
        } catch (\Exception $exception) {
            $message = $this->toPublicErrorMessage($exception->getMessage(), 'Unable to load story detail editor right now. Please try again.');
            if ($message === 'Story event not found') {
                $this->renderNotFound($message);
                return;
            }

            $this->renderBadRequest($message);
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->renderInternalError('Unable to load story detail editor right now. Please try again.');
        }
    }

    // POST method: process story CMS update requests, delegate update logic to the service layer, and provide user feedback.
    public function updateStory(array $vars = []): void
    {
        $this->requireRole(UserRole::Admin->value);
        $returnTo = $this->resolveReturnToPath();

        try {
            $this->verifyCsrf();

            $mode = $this->storyRequestMapper->mode($_POST);

            if ($mode === 'homepage_content') {
                $this->storyCmsService->updateHomepage($this->storyRequestMapper->mapHomepage($_POST, $_FILES));
            } elseif ($mode === 'detail_content') {
                $eventId = (int)($_POST['event_id'] ?? 0);
                if ($eventId <= 0) {
                    throw new \Exception('Missing story event id');
                }

                $this->storyCmsService->updateDetail($eventId, $this->storyRequestMapper->mapDetail($_POST, $_FILES));
            } else {
                throw new \Exception('Invalid story update mode');
            }

            $this->ok($returnTo, 'Story content updated successfully');
        }
        // catch validation and expected errors to provide user feedback (this includes validation errors from StoryService)
        catch (\Exception $exception) {
            $publicMessage = $this->toPublicErrorMessage(
                $exception->getMessage(),
                'Unable to update story content. Please check your input and try again.'
            );
            $this->error($publicMessage);

            if (str_starts_with($returnTo, '/admin/story/detailpage')) {
                $eventId = (int)($_POST['event_id'] ?? 0);
                $this->renderAdminDetailEditorFallback($eventId);
                return;
            }

            $this->view('admin/edit_story_homepage', ['vm' => $this->buildAdminHomepageViewModel()]);
        }
        // catch any unexpected errors to prevent information leakage and provide a generic error message
        catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->error('Something went wrong while updating story content. Please try again.');

            if (str_starts_with($returnTo, '/admin/story/detailpage')) {
                $eventId = (int)($_POST['event_id'] ?? 0);
                $this->renderAdminDetailEditorFallback($eventId);
                return;
            }

            $this->view('admin/edit_story_homepage', ['vm' => $this->buildAdminHomepageViewModel()]);
        }
    }

    // Helper method: resolve and whitelist the return path after form submit to prevent unsafe redirects.
    private function resolveReturnToPath(): string
    {
        $requestedReturnPath = (string)($_POST['return_to'] ?? '/admin/story/homepage');
        if ($requestedReturnPath === '/admin/story' || $requestedReturnPath === '/admin/story/homepage') {
            return $requestedReturnPath;
        }

        if (preg_match('#^/admin/story/detailpage(?:/\d+)?$#', $requestedReturnPath) === 1) {
            return $requestedReturnPath;
        }

        return '/admin/story/homepage';
    }

    // Helper method: resolve event id only from route variables.
    private function resolveEventId(array $vars): int
    {
        return (int)($vars['eventId'] ?? 0);
    }

    // Helper method: resolve a default Story event id for detail CMS when route id is omitted.
    private function resolveDefaultDetailEventId(): int
    {
        $adminHomepage = $this->storyService->getAdminHomepage();
        return (int)($adminHomepage->firstEventId ?? 0);
    }

    // Helper method: resolve default Story slug for public detail route when slug is omitted.
    private function resolveDefaultPublicDetailSlug(): string
    {
        $landing = $this->storyService->getLandingPage();
        $firstEvent = $landing->events[0] ?? null;
        return trim((string)($firstEvent?->slug ?? ''));
    }

    // Helper method: verify CSRF token before processing any story CMS update request.
    private function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['csrf'] ?? null)) {
            throw new \Exception('Bad request (CSRF)');
        }
    }

    // Helper method: build public landing page view model.
    private function buildLandingPageViewModel(): StoryLandingPageViewModel
    {
        return $this->storyService->getLandingPage();
    }

    // Helper method: build admin homepage editor view model.
    private function buildAdminHomepageViewModel(): StoryAdminHomepageViewModel
    {
        return $this->storyService->getAdminHomepage();
    }

    // Helper method: build admin detail editor view model for one event.
    private function buildAdminDetailViewModel(int $eventId): StoryAdminDetailViewModel
    {
        $viewModel = $this->storyService->getAdminDetail($eventId);
        if ($viewModel === null) {
            throw new \Exception('Story event not found');
        }

        return $viewModel;
    }

    // Helper method: render a safe fallback for detail editor after failed updates.
    private function renderAdminDetailEditorFallback(int $eventId): void
    {
        if ($eventId <= 0) {
            $this->renderBadRequest('Missing story event id');
            return;
        }

        try {
            $this->view('admin/edit_story_detailpage', ['vm' => $this->buildAdminDetailViewModel($eventId)]);
        } catch (\Exception $exception) {
            $message = $this->toPublicErrorMessage($exception->getMessage(), 'Unable to load story detail editor right now. Please try again.');
            if ($message === 'Story event not found') {
                $this->renderNotFound($message);
                return;
            }

            $this->renderBadRequest($message);
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            $this->renderInternalError('Unable to load story detail editor right now. Please try again.');
        }
    }

    // Helper method: render one 400 response with shared error view.
    private function renderBadRequest(string $message): void
    {
        http_response_code(400);
        $this->error($message);
        $this->view('Shared/error');
    }

    // Helper method: render one 404 response with shared error view.
    private function renderNotFound(string $message): void
    {
        http_response_code(404);
        $this->error($message);
        $this->view('Shared/error');
    }

    // Helper method: render one 500 response with shared error view.
    private function renderInternalError(string $message): void
    {
        http_response_code(500);
        $this->error($message);
        $this->view('Shared/error');
    }

    // Helper method: map technical/low-level errors to safe user-facing messages.
    private function toPublicErrorMessage(string $message, string $fallback): string
    {
        $normalizedMessage = trim($message);
        if ($normalizedMessage === '') {
            return $fallback;
        }

        return match ($normalizedMessage) {
            'Bad request (CSRF)' => 'Your session expired. Refresh the page and try again.',
            'Missing story event id' => 'Select a Story event before opening or saving detail content.',
            'Invalid story update mode' => 'Invalid Story update request. Refresh the page and try again.',
            'Story event not found' => 'Story event not found',
            'Failed to update Story homepage' => 'Could not save Story homepage. Please try again.',
            'Failed to update Story detail content' => 'Could not save Story detail content. Please try again.',
            'Failed to load Story admin homepage' => 'Could not load Story homepage editor. Please try again.',
            'Failed to load Story admin detail' => 'Could not load Story detail editor. Please try again.',
            'Failed to load Story landing page' => 'Could not load Story page right now. Please try again.',
            'Failed to load Story detail page' => 'Could not load Story detail right now. Please try again.',
            default => $normalizedMessage,
        };
    }
}
