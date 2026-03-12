<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Repository\Page\IPageRepository;
use App\Repository\Page\PageRepository;

class PageSectionsAdminController extends Controller
{
      private const SECTION_IMAGE_TYPES = [
        'hero_banner',
        'about_section',
    ];
      private IPageRepository $pageRepository;
      
    public static function createDefault(): self
    {
        return new self(PageRepository::createDefault());
    }

    public function __construct(){
      $this->pageRepository = PageRepository::createDefault();
    }

    public function index(array $vars = []): void
    {
        //require_admin();

        $pageId = (int)($vars['pageId'] ?? 0);

        $page = $this->pageRepository->findPageRowById($pageId);
        if (!$page) {
            http_response_code(404);
            echo 'Page not found.';
            return;
        }

        $sections = $this->pageRepository->findSectionsByPageId($pageId);

        require __DIR__ . '/../../Views/admin/page-sections/index.php';
    }

    public function edit(array $vars = []): void
    {
        //require_admin();

        $id = (int)($vars['id'] ?? 0);

        $section = $this->pageRepository->findSectionById($id);
        if (!$section) {
            http_response_code(404);
            echo 'Section not found.';
            return;
        }

        $page = $this->pageRepository->findPageRowById($section->pageId);
        if (!$page) {
            http_response_code(404);
            echo 'Parent page not found.';
            return;
        }

        $inputs = [
            'section_type' => $section->sectionType,
            'title' => $section->title ?? '',
            'content' => $section->content ?? '',
            'image_url' => $section->imageUrl ?? '',
            'sort_order' => $section->sortOrder,
            'is_visible' => $section->isVisible ? '1' : '0',
            'button_text' => $section->buttonText ?? '',
            'button_url' => $section->buttonUrl ?? '',
            'subtitle' => $section->subtitle ?? '',
            'label_text' => $section->labelText ?? '',
        ];

        $errors = [];

        require __DIR__ . '/../../Views/admin/page-sections/edit.php';
    }

    public function update(array $vars = []): void
    {
        //require_admin();
        //require_csrf();

        $id = (int)($vars['id'] ?? 0);

        $section = $this->pageRepository->findSectionById($id);
        if (!$section) {
            http_response_code(404);
            echo 'Section not found.';
            return;
        }

        $page = $this->pageRepository->findPageRowById($section->pageId);
        if (!$page) {
            http_response_code(404);
            echo 'Parent page not found.';
            return;
        }

        $inputs = [
            'section_type' => trim($_POST['section_type'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'content' => trim($_POST['content'] ?? ''),
            'image_url' => trim($_POST['existing_image_url'] ?? ''),
            'sort_order' => trim($_POST['sort_order'] ?? '0'),
            'is_visible' => isset($_POST['is_visible']) ? '1' : '0',
            'button_text' => trim($_POST['button_text'] ?? ''),
            'button_url' => trim($_POST['button_url'] ?? ''),
            'subtitle' => trim($_POST['subtitle'] ?? ''),
            'label_text' => trim($_POST['label_text'] ?? ''),
        ];

        $errors = $this->validateSectionInputs($inputs);

        $uploadedImageName = null;
        if ($this->sectionUsesImageUpload($inputs['section_type'])) {
            $uploadedImageName = $this->handleSectionImageUpload($_FILES['image_file'] ?? null, $errors);
            if ($uploadedImageName !== null) {
                $inputs['image_url'] = $uploadedImageName;
            }
        }

        if (!empty($errors)) {
            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
            return;
        }

        $this->pageRepository->updateSection($id, [
            'section_type' => $inputs['section_type'],
            'title' => $inputs['title'] !== '' ? $inputs['title'] : null,
            'content' => $inputs['content'] !== '' ? $inputs['content'] : null,
            'image_url' => $inputs['image_url'] !== '' ? $inputs['image_url'] : null,
            'sort_order' => (int)$inputs['sort_order'],
            'is_visible' => (int)$inputs['is_visible'],
            'button_text' => $inputs['button_text'] !== '' ? $inputs['button_text'] : null,
            'button_url' => $inputs['button_url'] !== '' ? $inputs['button_url'] : null,
            'subtitle' => $inputs['subtitle'] !== '' ? $inputs['subtitle'] : null,
            'label_text' => $inputs['label_text'] !== '' ? $inputs['label_text'] : null,
        ]);

        $_SESSION['flash_success'] = 'Section updated successfully.';
        header('Location: /admin/pages/' . $section->pageId . '/sections');
        exit;
    }

    public function delete(array $vars = []): void
    {
        //require_admin();
        //require_csrf();

        $id = (int)($vars['id'] ?? 0);

        $section = $this->pageRepository->findSectionById($id);
        if (!$section) {
            http_response_code(404);
            echo 'Section not found.';
            return;
        }

        $pageId = $section->pageId;

        $this->pageRepository->deleteSection($id);

        $_SESSION['flash_success'] = 'Section deleted successfully.';
        header('Location: /admin/pages/' . $pageId . '/sections');
        exit;
    }

    private function validateSectionInputs(array $inputs): array
    {
        $errors = [];

        if ($inputs['section_type'] === '') {
            $errors['section_type'] = 'Section type is required.';
        }

        if ($inputs['sort_order'] === '' || !is_numeric($inputs['sort_order'])) {
            $errors['sort_order'] = 'Sort order must be a number.';
        }

        if ($inputs['title'] !== '' && mb_strlen($inputs['title']) > 200) {
            $errors['title'] = 'Title cannot be longer than 200 characters.';
        }

        if ($inputs['button_text'] !== '' && mb_strlen($inputs['button_text']) > 255) {
            $errors['button_text'] = 'Button text cannot be longer than 255 characters.';
        }

        if ($inputs['button_url'] !== '' && mb_strlen($inputs['button_url']) > 255) {
            $errors['button_url'] = 'Button URL cannot be longer than 255 characters.';
        }

        if ($inputs['subtitle'] !== '' && mb_strlen($inputs['subtitle']) > 255) {
            $errors['subtitle'] = 'Subtitle cannot be longer than 255 characters.';
        }

        if ($inputs['label_text'] !== '' && mb_strlen($inputs['label_text']) > 255) {
            $errors['label_text'] = 'Label text cannot be longer than 255 characters.';
        }

        return $errors;
    }

    private function sectionUsesImageUpload(string $sectionType): bool
    {
        return in_array($sectionType, self::SECTION_IMAGE_TYPES, true);
    }

    private function handleSectionImageUpload(?array $file, array &$errors): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            $errors['image_file'] = 'Image upload failed.';
            return null;
        }

        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/svg+xml' => 'svg',
        ];

        $tmpPath = $file['tmp_name'] ?? '';
        $mimeType = is_file($tmpPath) ? mime_content_type($tmpPath) : false;

        if (!$mimeType || !isset($allowedMimeTypes[$mimeType])) {
            $errors['image_file'] = 'Only JPG, PNG, WEBP, and SVG files are allowed.';
            return null;
        }

        $extension = $allowedMimeTypes[$mimeType];
        $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($file['name'] ?? 'section-image', PATHINFO_FILENAME));
        $safeBase = trim($safeBase ?: 'section-image', '-');
        $fileName = $safeBase . '-' . time() . '.' . $extension;

        $uploadDir = dirname(__DIR__, 3) . '/public/assets/jazz/';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            $errors['image_file'] = 'Failed to create upload directory.';
            return null;
        }

        $destination = $uploadDir . $fileName;

        if (!move_uploaded_file($tmpPath, $destination)) {
            $errors['image_file'] = 'Failed to save uploaded image.';
            return null;
        }

        return $fileName;
    }
    
    private function admin(): void
    { $this->requireRole('admin'); }
}