<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Repository\Page\IPageRepository;
use App\Repository\Page\PageRepository;

class PagesAdminController extends Controller
{
      private IPageRepository $pageRepository;
    public static function createDefault(): self
    {
        return new self(PageRepository::createDefault());
    }

    public function __construct() {
      $this->pageRepository = PageRepository::createDefault();
    }

    public function index(): void
    {
        $this->admin();

        $pages = $this->pageRepository->getAllPages();

        require __DIR__ . '/../../Views/admin/pages/index.php';
    }

    public function create(): void
    {
        $this->admin();

        $inputs = [
            'event_id' => '',
            'event_type_id' => '',
            'title' => '',
            'slug' => '',
        ];
        $errors = [];

        $eventTypes = $this->pageRepository->getAllEventTypes();
        $events = $this->pageRepository->getAllEvents();

        require __DIR__ . '/../../Views/admin/pages/create.php';
    }

    public function store(): void
    {
        $this->admin();
        //require_csrf();

        $inputs = [
            'event_id' => trim($_POST['event_id'] ?? ''),
            'event_type_id' => trim($_POST['event_type_id'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
        ];

        $errors = $this->validatePageInputs($inputs);

        if (!empty($errors)) {
            require __DIR__ . '/../../Views/admin/pages/create.php';
            return;
        }

        $this->pageRepository->createPage([
            'event_id' => $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
            'event_type_id' => $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
            'title' => $inputs['title'] !== '' ? $inputs['title'] : null,
            'slug' => $inputs['slug'] !== '' ? $inputs['slug'] : null,
            'created_by' => (int) ($_SESSION['user']['id'] ?? 1),
        ]);

        $_SESSION['flash_success'] = 'Page created successfully.';
        header('Location: /admin/pages');
        exit;
    }

    public function edit(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);
        $page = $this->pageRepository->findPageRowById($id);

        if (!$page) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        $inputs = [
            'event_id' => $page['event_id'] ?? '',
            'event_type_id' => $page['event_type_id'] ?? '',
            'title' => $page['title'] ?? '',
            'slug' => $page['slug'] ?? '',
        ];
        $errors = [];
        $eventTypes = $this->pageRepository->getAllEventTypes();
        $events = $this->pageRepository->getAllEvents();

        require __DIR__ . '/../../Views/admin/pages/edit.php';
    }

    public function update(array $vars = []): void
    {
        $this->admin();
        //require_csrf();

        $id = (int) ($vars['id'] ?? 0);
        $page = $this->pageRepository->findPageRowById($id);

        if (!$page) {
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

        if (!empty($errors)) {
            require __DIR__ . '/../../Views/admin/pages/edit.php';
            return;
        }

        $this->pageRepository->updatePage($id, [
            'event_id' => $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
            'event_type_id' => $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
            'title' => $inputs['title'] !== '' ? $inputs['title'] : null,
            'slug' => $inputs['slug'] !== '' ? $inputs['slug'] : null,
        ]);

        $_SESSION['flash_success'] = 'Page updated successfully.';
        header('Location: /admin/pages');
        exit;
    }

    public function delete(array $vars = []): void
    {
        $this->admin();
        //require_csrf();

        $id = (int) ($vars['id'] ?? 0);

        $page = $this->pageRepository->findPageRowById($id);
        if (!$page) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        $this->pageRepository->deletePage($id);

        $_SESSION['flash_success'] = 'Page deleted successfully.';
        header('Location: /admin/pages');
        exit;
    }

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

    private function admin(): void
    { $this->requireRole('admin'); }
}