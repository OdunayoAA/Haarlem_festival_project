<?php
namespace App\Controllers\Admin;

use App\Framework\Database;
use App\Repositories\Jazz\JazzPageRepository;
use App\Repositories\Jazz\JazzEventRepository;

final class JazzCmsController
{
    private \PDO $pdo;
    private JazzPageRepository $pages;
    private JazzEventRepository $events;

    public function __construct()
    {
        $this->pdo = Database::pdo();
        $this->pages = new JazzPageRepository($this->pdo);
        $this->events = new JazzEventRepository($this->pdo);
    }

    private function requireAdmin(): void
    {
        // Adjust to your auth/session structure
        $role = $_SESSION['user']['role'] ?? null;
        if ($role !== 'admin') {
            http_response_code(403);
            $ViewBag = ['error' => 'Forbidden'];
            require __DIR__ . '/Shared/error.php';
            exit;
        }
    }

    public function editMain(): void
    {
        //$this->requireAdmin();

        $page = $this->pages->findPageBySlug('jazz');
        if (!$page) {
            $pageId = $this->pages->createPage(null, 'Jazz', 'jazz', (int)($_SESSION['user']['id'] ?? 1));
            $page = $this->pages->findPageById($pageId);
        }

        $sections = $this->pages->findSectionsByPageId((int)$page['id']);

        $ViewBag = ['page' => $page, 'sections' => $sections, 'mode' => 'main'];
        require __DIR__ . '/../../Views/admin/jazz/edit_page.php';
    }

    public function saveMain(): void
    {
        //$this->requireAdmin();

        $pageId = (int)($_POST['page_id'] ?? 0);
        $sections = $_POST['sections'] ?? [];

        foreach ($sections as $sectionId => $data) {
            $this->pages->updateSection(
                (int)$sectionId,
                $data['section_type'] ?? 'text_block',
                $data['title'] ?? null,
                $data['content'] ?? null,
                $data['image_url'] ?? null
            );
        }

        header("Location: /admin/jazz");
        exit;
    }

    public function editEvent(array $vars): void
    {
        //$this->requireAdmin();

        $eventId = (int)($vars['id'] ?? 0);
        $event = $this->events->findById($eventId);

        if (!$event) {
            http_response_code(404);
            $ViewBag = ['error' => 'Event not found'];
            require __DIR__ . '/Shared/error.php';
            return;
        }

        $page = $this->pages->findPageByEventId($eventId);
        if (!$page) {
            $pageId = $this->pages->createPage($eventId, $event['title'], $event['slug'], (int)($_SESSION['user']['id'] ?? 1));
            $page = $this->pages->findPageById($pageId);
        }

        $sections = $this->pages->findSectionsByPageId((int)$page['id']);

        $ViewBag = ['event' => $event, 'page' => $page, 'sections' => $sections, 'mode' => 'event'];
        require __DIR__ . '/../../Views/admin/jazz/edit_page.php';
    }

    public function saveEvent(array $vars): void
    {
        //$this->requireAdmin();

        $eventId = (int)($vars['id'] ?? 0);
        $pageId = (int)($_POST['page_id'] ?? 0);
        $sections = $_POST['sections'] ?? [];

        foreach ($sections as $sectionId => $data) {
            $this->pages->updateSection(
                (int)$sectionId,
                $data['section_type'] ?? 'text_block',
                $data['title'] ?? null,
                $data['content'] ?? null,
                $data['image_url'] ?? null
            );
        }

        header("Location: /admin/jazz/event/$eventId");
        exit;
    }

    public function addSection(): void
    {
        //$this->requireAdmin();

        $pageId = (int)($_POST['page_id'] ?? 0);
        $type = $_POST['section_type'] ?? 'text_block';

        $this->pages->createSection($pageId, $type, null, null, null);

        $back = $_SERVER['HTTP_REFERER'] ?? '/admin/jazz';
        header("Location: $back");
        exit;
    }

    public function deleteSection(): void
    {
        //$this->requireAdmin();

        $sectionId = (int)($_POST['section_id'] ?? 0);
        $this->pages->deleteSection($sectionId);

        $back = $_SERVER['HTTP_REFERER'] ?? '/admin/jazz';
        header("Location: $back");
        exit;
    }
}