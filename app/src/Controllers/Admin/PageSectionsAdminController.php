<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Cms\CmsEventService;
use App\Services\Cms\ICmsEventService;
use App\ViewModels\Admin\PageSections\PageSectionEditViewModel;
use App\ViewModels\Admin\PageSections\PageSectionListItemViewModel;

class PageSectionsAdminController extends Controller
{
    private const SECTION_IMAGE_TYPES = [
        'hero_banner',
        'about_section',
    ];

    private IPageRepository $pageRepository;
    private IPageSectionRepository $sectionRepository;
    private ICmsEventService $cmsEventService;

    public function __construct(
        ?IPageRepository $pageRepository = null,
        ?IPageSectionRepository $sectionRepository = null,
        ?ICmsEventService $cmsEventService = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->sectionRepository = $sectionRepository ?? new PageSectionRepository();
        $this->cmsEventService = $cmsEventService ?? new CmsEventService();
    }

    public static function createDefault(): self
    {
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new CmsEventService()
        );
    }

    public function index(array $vars = []): void
    {
        $this->admin();

        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $page = $this->pageRepository->findById($pageId);

            if ($page === null) {
                http_response_code(404);
                echo 'Page not found.';
                return;
            }

            $sections = $this->sectionRepository->findByPageId($pageId);
            $pageTitle = $page->title ?? $page->slug ?? 'Untitled Page';

            $sectionItems = array_map(
                fn($section) => new PageSectionListItemViewModel(
                    id: $section->id ?? 0,
                    pageId: $section->pageId,
                    sectionType: $section->sectionType,
                    title: $section->title ?? '',
                    sortOrder: $section->sortOrder ?? 0,
                    isVisible: (bool) ($section->isVisible ?? false),
                ),
                $sections
            );

            require __DIR__ . '/../../Views/admin/page-sections/index.php';
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(400);
            echo 'Failed to load page sections.';
        }
    }

    public function edit(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $section = $this->sectionRepository->findById($id);

            if ($section === null) {
                http_response_code(404);
                echo 'Section not found.';
                return;
            }

            $page = $this->pageRepository->findById($section->pageId);

            if ($page === null) {
                http_response_code(404);
                echo 'Parent page not found.';
                return;
            }

            $viewModel = $this->buildSectionEditViewModel(
                sectionId: $section->id ?? 0,
                pageId: $section->pageId,
                sectionType: $section->sectionType,
                inputs: [
                    'section_type' => $section->sectionType,
                    'title' => $section->title ?? '',
                    'content' => $section->content ?? '',
                    'image_url' => $section->imageUrl ?? '',
                    'sort_order' => (string) ($section->sortOrder ?? 0),
                    'is_visible' => $section->isVisible ? '1' : '0',
                    'button_text' => $section->buttonText ?? '',
                    'button_url' => $section->buttonUrl ?? '',
                    'subtitle' => $section->subtitle ?? '',
                    'label_text' => $section->labelText ?? '',
                ],
                errors: []
            );

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(400);
            echo 'Failed to load section.';
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $section = $this->sectionRepository->findById($id);

            if ($section === null) {
                http_response_code(404);
                echo 'Section not found.';
                return;
            }

            $page = $this->pageRepository->findById($section->pageId);

            if ($page === null) {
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

            if ($this->sectionUsesImageUpload($inputs['section_type'])) {
                $uploadedImageName = $this->handleSectionImageUpload($_FILES['image_file'] ?? null, $errors);
                if ($uploadedImageName !== null) {
                    $inputs['image_url'] = $uploadedImageName;
                }
            }

            if ($errors !== []) {
                $viewModel = $this->buildSectionEditViewModel(
                    sectionId: $section->id ?? 0,
                    pageId: $section->pageId,
                    sectionType: $inputs['section_type'],
                    inputs: $inputs,
                    errors: $errors
                );

                require __DIR__ . '/../../Views/admin/page-sections/edit.php';
                return;
            }

            $this->cmsEventService->updateSection($id, [
                'section_type' => $inputs['section_type'],
                'title' => $inputs['title'],
                'content' => $inputs['content'],
                'image_url' => $inputs['image_url'],
                'sort_order' => (int) $inputs['sort_order'],
                'is_visible' => $inputs['is_visible'] === '1',
                'button_text' => $inputs['button_text'],
                'button_url' => $inputs['button_url'],
                'subtitle' => $inputs['subtitle'],
                'label_text' => $inputs['label_text'],
            ]);

            $_SESSION['flash_success'] = 'Section updated successfully.';
            header('Location: /admin/pages/' . $section->pageId . '/sections');
            exit;
        } catch (\Exception $exception) {
            $viewModel = $this->buildSectionEditViewModel(
                sectionId: $id,
                pageId: isset($section) && $section !== null ? $section->pageId : 0,
                sectionType: $inputs['section_type'] ?? '',
                inputs: $inputs ?? [],
                errors: ['form' => $exception->getMessage()]
            );

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        }
    }

    public function delete(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $section = $this->sectionRepository->findById($id);

            if ($section === null) {
                http_response_code(404);
                echo 'Section not found.';
                return;
            }

            $pageId = $section->pageId;

            $this->cmsEventService->deleteSection($id);

            $_SESSION['flash_success'] = 'Section deleted successfully.';
            header('Location: /admin/pages/' . $pageId . '/sections');
            exit;
        } catch (\Exception $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            header('Location: /admin/pages');
            exit;
        }
    }

    /**
     * @param array<string, string> $inputs
     * @param array<string, string> $errors
     */
    private function buildSectionEditViewModel(
        int $sectionId,
        int $pageId,
        string $sectionType,
        array $inputs,
        array $errors,
    ): PageSectionEditViewModel {
        return new PageSectionEditViewModel(
            id: $sectionId,
            pageId: $pageId,
            sectionType: $sectionType,
            heading: 'Edit Section #' . $sectionId,
            formAction: '/admin/sections/' . $sectionId . '/update',
            inputs: $inputs,
            errors: $errors,
            showTitle: in_array($sectionType, [
                'hero_banner',
                'about_section',
                'artist_overview',
                'festival_passes',
                'event_meta',
                'event_description',
                'albums_highlights',
                'gallery',
            ], true),
            showContent: in_array($sectionType, [
                'hero_banner',
                'about_section',
                'artist_overview',
                'festival_passes',
                'event_hero',
                'event_meta',
                'event_description',
                'albums_highlights',
                'gallery',
            ], true),
            showImageUpload: in_array($sectionType, [
                'hero_banner',
                'about_section',
            ], true),
            showButton: in_array($sectionType, [
                'hero_banner',
                'artist_overview',
                'event_hero',
                'event_meta',
            ], true),
            showLabelText: in_array($sectionType, [
                'hero_banner',
                'about_section',
            ], true),
            showSubtitle: in_array($sectionType, [
                'about_section',
                'festival_passes',
            ], true),
        );
    }

    /**
     * @param array<string, string> $inputs
     * @return array<string, string>
     */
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

    /**
     * @param array<string, mixed>|null $file
     * @param array<string, string> $errors
     */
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
            'image/png' => 'png',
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
    {
        $this->requireRole('admin');
    }
}