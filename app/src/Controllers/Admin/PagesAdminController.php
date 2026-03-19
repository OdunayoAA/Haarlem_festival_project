<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Page;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\ViewModels\Admin\Pages\PageFormViewModel;
use App\ViewModels\Admin\Pages\PageListItemViewModel;

class PagesAdminController extends Controller
{
    private ICmsPageService $cmsPageService;

    public function __construct(?ICmsPageService $cmsPageService = null)
    {
        $this->cmsPageService = $cmsPageService ?? new CmsPageService();
    }

    public static function createDefault(): self
    {
        return new self(new CmsPageService());
    }

    public function index(): void
    {
        $this->admin();

        try {
            $pages = $this->cmsPageService->getPages();

            $pageItems = array_map(
                fn(Page $page): PageListItemViewModel => $this->mapPageToListItemViewModel($page),
                $pages
            );
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/pages/index.php';
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(400);
            echo 'Failed to load pages.';
        }
    }

    public function create(): void
    {
        $this->admin();
        $csrfToken = $this->csrfToken();

        $viewModel = new PageFormViewModel(
            id: null,
            heading: 'Create Page',
            formAction: '/admin/pages/store',
            inputs: [
                'event_id' => '',
                'event_type_id' => '',
                'title' => '',
                'slug' => '',
            ],
            errors: [],
        );

        require __DIR__ . '/../../Views/admin/pages/create.php';
    }

    public function store(): void
    {
        $this->admin();

        $inputs = [
            'event_id' => trim($_POST['event_id'] ?? ''),
            'event_type_id' => trim($_POST['event_type_id'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
        ];

        try {
            $this->requireCsrfToken();
            $errors = $this->validatePageInputs($inputs);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = new PageFormViewModel(
                    id: null,
                    heading: 'Create Page',
                    formAction: '/admin/pages/store',
                    inputs: $inputs,
                    errors: $errors,
                );

                require __DIR__ . '/../../Views/admin/pages/create.php';
                return;
            }

            $page = new Page(
                id: null,
                event_id: $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
                event_type_id: $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
                title: $inputs['title'] !== '' ? $inputs['title'] : null,
                slug: $inputs['slug'] !== '' ? $inputs['slug'] : null,
                created_by: (int) ($_SESSION['user']['id'] ?? 1),
            );

            $this->cmsPageService->createPage($page);

            $_SESSION['flash_success'] = 'Page created successfully.';
            header('Location: /admin/pages');
            exit;
        } catch (\Exception $exception) {
            $csrfToken = $this->csrfToken();
            $viewModel = new PageFormViewModel(
                id: null,
                heading: 'Create Page',
                formAction: '/admin/pages/store',
                inputs: $inputs,
                errors: ['form' => $exception->getMessage()],
            );

            require __DIR__ . '/../../Views/admin/pages/create.php';
        }
    }

    public function edit(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $page = $this->cmsPageService->getPageById($id);

            if ($page === null) {
                http_response_code(404);
                echo 'Page not found.';
                return;
            }

            $viewModel = new PageFormViewModel(
                id: $page->id,
                heading: 'Edit Page #' . (int) $page->id,
                formAction: '/admin/pages/' . (int) $page->id . '/update',
                inputs: [
                    'event_id' => $page->event_id !== null ? (string) $page->event_id : '',
                    'event_type_id' => $page->event_type_id !== null ? (string) $page->event_type_id : '',
                    'title' => $page->title ?? '',
                    'slug' => $page->slug ?? '',
                ],
                errors: [],
            );
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/pages/edit.php';
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(400);
            echo 'Failed to load page.';
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $existingPage = $this->cmsPageService->getPageById($id);

            if ($existingPage === null) {
                http_response_code(404);
                echo 'Page not found.';
                return;
            }

            $inputs = [
                'event_id' => trim($_POST['event_id'] ?? ''),
                'event_type_id' => trim($_POST['event_type_id'] ?? ''),
                'title' => trim($_POST['title'] ?? ''),
                'slug' => trim($_POST['slug'] ?? ''),
            ];

            $errors = $this->validatePageInputs($inputs);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = new PageFormViewModel(
                    id: $existingPage->id,
                    heading: 'Edit Page #' . (int) $existingPage->id,
                    formAction: '/admin/pages/' . (int) $existingPage->id . '/update',
                    inputs: $inputs,
                    errors: $errors,
                );

                require __DIR__ . '/../../Views/admin/pages/edit.php';
                return;
            }

            $updatedPage = new Page(
                id: $existingPage->id,
                event_id: $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
                event_type_id: $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
                title: $inputs['title'] !== '' ? $inputs['title'] : null,
                slug: $inputs['slug'] !== '' ? $inputs['slug'] : null,
                created_by: $existingPage->created_by,
                event_type: $existingPage->eventType,
                sections: $existingPage->sections,
            );

            $this->cmsPageService->updatePage($updatedPage);

            $_SESSION['flash_success'] = 'Page updated successfully.';
            header('Location: /admin/pages');
            exit;
        } catch (\Exception $exception) {
            $csrfToken = $this->csrfToken();
            $viewModel = new PageFormViewModel(
                id: $id,
                heading: 'Edit Page #' . $id,
                formAction: '/admin/pages/' . $id . '/update',
                inputs: [
                    'event_id' => trim($_POST['event_id'] ?? ''),
                    'event_type_id' => trim($_POST['event_type_id'] ?? ''),
                    'title' => trim($_POST['title'] ?? ''),
                    'slug' => trim($_POST['slug'] ?? ''),
                ],
                errors: ['form' => $exception->getMessage()],
            );

            require __DIR__ . '/../../Views/admin/pages/edit.php';
        }
    }

    public function delete(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $page = $this->cmsPageService->getPageById($id);

            if ($page === null) {
                http_response_code(404);
                echo 'Page not found.';
                return;
            }

            $this->cmsPageService->deletePage($id);

            $_SESSION['flash_success'] = 'Page deleted successfully.';
            header('Location: /admin/pages');
            exit;
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            header('Location: /admin/pages');
            exit;
        }
    }

    /**
     * @param array<string, string> $inputs
     * @return array<string, string>
     */
    private function validatePageInputs(array $inputs): array
    {
        $errors = [];

        if ($inputs['event_id'] !== '' && !ctype_digit($inputs['event_id'])) {
            $errors['event_id'] = 'Event ID must be a number.';
        }

        if ($inputs['event_type_id'] !== '' && !ctype_digit($inputs['event_type_id'])) {
            $errors['event_type_id'] = 'Event Type ID must be a number.';
        }

        if ($inputs['title'] !== '' && mb_strlen($inputs['title']) > 200) {
            $errors['title'] = 'Title cannot be longer than 200 characters.';
        }

        if ($inputs['slug'] !== '' && mb_strlen($inputs['slug']) > 200) {
            $errors['slug'] = 'Slug cannot be longer than 200 characters.';
        }

        if ($inputs['event_id'] === '' && $inputs['event_type_id'] === '' && $inputs['slug'] === '') {
            $errors['form'] = 'Please provide at least an event type or a slug.';
        }

        return $errors;
    }

    private function mapPageToListItemViewModel(Page $page): PageListItemViewModel
    {
        return new PageListItemViewModel(
            id: $page->id ?? 0,
            title: $page->title ?? '',
            slug: $page->slug ?? '',
            eventType: $page->eventType,
            eventId: $page->event_id !== null ? (string) $page->event_id : '',
            sectionsCount: count($page->sections),
        );
    }

    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
