<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\ViewModels\Admin\PageSections\PageSectionEditViewModel;
use App\ViewModels\Admin\PageSections\PageSectionListItemViewModel;
use RuntimeException;

final class PageSectionsAdminController extends Controller
{
    private const BASIC_IMAGE_SECTION_TYPES = [
        'hero',
        'hero_banner',
        'about_section',
        'about_us',
        'gallery',
        'history',
        'stories',
        'jazz_card',
        'yummy_card',
        'dance_card',
        'stories_card',
        'history_card',
        'explore_tile_a',
        'explore_tile_b',
        'explore_tile_c',
        'explore_tile_d',
        'event_hero',
    ];

    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
    }

    public static function createDefault(): self
    {
        return new self(new CmsPageService());
    }

    public function index(array $vars = []): void
    {
        $this->admin();

        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $page = $this->requirePage($pageId);
            $sectionItems = array_map(
                fn(PageSection $section): PageSectionListItemViewModel => new PageSectionListItemViewModel(
                    id: $section->id ?? 0,
                    pageId: $section->page_id,
                    sectionType: $section->section_type,
                    title: $section->title ?? '',
                    sortOrder: (int) ($section->sort_order ?? 0),
                    isVisible: (bool) ($section->is_visible ?? true),
                ),
                $page->sections
            );
            $pageTitle = $this->pageDisplayTitle($page);
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/page-sections/index.php';
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(404);
            echo 'Page not found.';
        }
    }

    public function create(array $vars = []): void
    {
        $this->admin();

        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $page = $this->requirePage($pageId);
            $sectionTypeOptions = $this->sectionTypeOptionsForPage($page);
            $defaultSectionType = (string) ($_GET['section_type'] ?? ($sectionTypeOptions[0] ?? 'hero_banner'));
            $inputs = $this->buildDefaultInputs($defaultSectionType);
            $viewModel = $this->buildEditViewModel(
                page: $page,
                section: null,
                inputs: $inputs,
                errors: [],
                heading: 'Create Section',
                formAction: '/admin/pages/' . $pageId . '/sections/store',
                sectionTypeOptions: $sectionTypeOptions,
            );
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(404);
            echo 'Page not found.';
        }
    }

    public function store(array $vars = []): void
    {
        $this->admin();

        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $this->requireCsrfToken();
            $page = $this->requirePage($pageId);
            $sectionTypeOptions = $this->sectionTypeOptionsForPage($page);
            $inputs = $this->collectInputs($page, null);
            $errors = $this->validateInputs($page, $inputs, $sectionTypeOptions);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = $this->buildEditViewModel(
                    page: $page,
                    section: null,
                    inputs: $inputs,
                    errors: $errors,
                    heading: 'Create Section',
                    formAction: '/admin/pages/' . $pageId . '/sections/store',
                    sectionTypeOptions: $sectionTypeOptions,
                );

                require __DIR__ . '/../../Views/admin/page-sections/edit.php';
                return;
            }

            $section = $this->buildSectionFromInputs($page, null, $inputs);
            $this->cmsPageService->createSection($section);

            $_SESSION['flash_success'] = 'Section created successfully.';
            header('Location: /admin/pages/' . $pageId . '/sections');
            exit;
        } catch (RuntimeException $exception) {
            $page = $this->cmsPageService->getPageById($pageId);
            $sectionTypeOptions = $page !== null ? $this->sectionTypeOptionsForPage($page) : [];
            $inputs = $this->collectInputs($page, null, false);
            $csrfToken = $this->csrfToken();
            $viewModel = $this->buildEditViewModel(
                page: $page ?? new Page(id: $pageId),
                section: null,
                inputs: $inputs,
                errors: ['form' => $exception->getMessage()],
                heading: 'Create Section',
                formAction: '/admin/pages/' . $pageId . '/sections/store',
                sectionTypeOptions: $sectionTypeOptions,
            );

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        }
    }

    public function edit(array $vars = []): void
    {
        $this->admin();

        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $section = $this->requireSection($sectionId);
            $page = $this->requirePage($section->page_id);
            $sectionTypeOptions = $this->sectionTypeOptionsForPage($page);
            $viewModel = $this->buildEditViewModel(
                page: $page,
                section: $section,
                inputs: $this->buildInputsFromSection($page, $section),
                errors: [],
                heading: 'Edit Section #' . $sectionId,
                formAction: '/admin/sections/' . $sectionId . '/update',
                sectionTypeOptions: $sectionTypeOptions,
            );
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            http_response_code(404);
            echo 'Section not found.';
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();

        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $existingSection = $this->requireSection($sectionId);
            $page = $this->requirePage($existingSection->page_id);
            $sectionTypeOptions = $this->sectionTypeOptionsForPage($page);
            $inputs = $this->collectInputs($page, $existingSection);
            $errors = $this->validateInputs($page, $inputs, $sectionTypeOptions);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = $this->buildEditViewModel(
                    page: $page,
                    section: $existingSection,
                    inputs: $inputs,
                    errors: $errors,
                    heading: 'Edit Section #' . $sectionId,
                    formAction: '/admin/sections/' . $sectionId . '/update',
                    sectionTypeOptions: $sectionTypeOptions,
                );

                require __DIR__ . '/../../Views/admin/page-sections/edit.php';
                return;
            }

            $section = $this->buildSectionFromInputs($page, $existingSection, $inputs);
            $this->cmsPageService->updateSection($section);

            $_SESSION['flash_success'] = 'Section updated successfully.';
            header('Location: /admin/pages/' . $page->id . '/sections');
            exit;
        } catch (RuntimeException $exception) {
            $existingSection = $this->cmsPageService->getSectionById($sectionId);
            $page = $existingSection !== null ? $this->cmsPageService->getPageById($existingSection->page_id) : null;
            $sectionTypeOptions = $page !== null ? $this->sectionTypeOptionsForPage($page) : [];
            $inputs = $this->collectInputs($page, $existingSection, false);
            $csrfToken = $this->csrfToken();
            $viewModel = $this->buildEditViewModel(
                page: $page ?? new Page(id: $existingSection?->page_id),
                section: $existingSection,
                inputs: $inputs,
                errors: ['form' => $exception->getMessage()],
                heading: 'Edit Section #' . $sectionId,
                formAction: '/admin/sections/' . $sectionId . '/update',
                sectionTypeOptions: $sectionTypeOptions,
            );

            require __DIR__ . '/../../Views/admin/page-sections/edit.php';
        }
    }

    public function delete(array $vars = []): void
    {
        $this->admin();

        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $section = $this->requireSection($sectionId);
            $this->cmsPageService->deleteSection($sectionId);

            $_SESSION['flash_success'] = 'Section deleted successfully.';
            header('Location: /admin/pages/' . $section->page_id . '/sections');
            exit;
        } catch (RuntimeException $exception) {
            $_SESSION['flash_error'] = $exception->getMessage();
            header('Location: /admin/pages');
            exit;
        }
    }

    private function buildEditViewModel(
        Page $page,
        ?PageSection $section,
        array $inputs,
        array $errors,
        string $heading,
        string $formAction,
        array $sectionTypeOptions,
    ): PageSectionEditViewModel {
        $eventContext = $this->pageContext($page);
        $sectionType = trim((string) ($inputs['section_type'] ?? $section?->section_type ?? ''));
        $schema = $this->sectionSchema($eventContext, $sectionType);
        $currentImagePath = trim((string) ($inputs['image_url'] ?? ''));
        $structuredFields = [];

        foreach ($schema['fields'] as $field) {
            $fieldKey = (string) $field['key'];
            $field['value'] = trim((string) (($inputs['structured'][$fieldKey] ?? '')));
            $structuredFields[] = $field;
        }

        $structuredImageFields = [];

        foreach ($schema['imageFields'] as $field) {
            $fieldKey = (string) $field['key'];
            $storedValue = trim((string) (($inputs['structured_existing_images'][$fieldKey] ?? '')));
            $field['currentValue'] = $storedValue;
            $field['currentPreviewUrl'] = $this->resolvePublicImagePath($storedValue);
            $structuredImageFields[] = $field;
        }

        return new PageSectionEditViewModel(
            id: $section->id ?? 0,
            pageId: $page->id ?? 0,
            sectionType: $sectionType,
            eventType: $eventContext,
            heading: $heading,
            formAction: $formAction,
            inputs: $inputs,
            errors: $errors,
            sectionTypeOptions: $sectionTypeOptions,
            showTitle: (bool) $schema['showTitle'],
            showContent: (bool) $schema['showContent'],
            showImageUpload: (bool) $schema['showImageUpload'],
            showButton: (bool) $schema['showButton'],
            showLabelText: (bool) $schema['showLabelText'],
            showSubtitle: (bool) $schema['showSubtitle'],
            currentImagePreviewUrl: $this->resolvePublicImagePath($currentImagePath),
            structuredFields: $structuredFields,
            structuredImageFields: $structuredImageFields,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function buildDefaultInputs(string $sectionType): array
    {
        return [
            'section_type' => $sectionType,
            'title' => '',
            'subtitle' => '',
            'label_text' => '',
            'content' => '',
            'button_text' => '',
            'button_url' => '',
            'image_url' => '',
            'sort_order' => '0',
            'is_visible' => '1',
            'structured' => [],
            'structured_existing_images' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildInputsFromSection(Page $page, PageSection $section): array
    {
        $inputs = $this->buildDefaultInputs($section->section_type);
        $inputs['title'] = $section->title ?? '';
        $inputs['subtitle'] = $section->subtitle ?? '';
        $inputs['label_text'] = $section->label_text ?? '';
        $inputs['content'] = $section->content ?? '';
        $inputs['button_text'] = $section->button_text ?? '';
        $inputs['button_url'] = $section->button_url ?? '';
        $inputs['image_url'] = $section->image_url ?? '';
        $inputs['sort_order'] = (string) ($section->sort_order ?? 0);
        $inputs['is_visible'] = ($section->is_visible ?? true) ? '1' : '0';

        $schema = $this->sectionSchema($this->pageContext($page), $section->section_type);
        $decoded = $this->decodeJsonObject($section->content);

        foreach ($schema['fields'] as $field) {
            $fieldKey = (string) $field['key'];
            $inputs['structured'][$fieldKey] = trim((string) ($decoded[$fieldKey] ?? ''));
        }

        foreach ($schema['imageFields'] as $field) {
            $fieldKey = (string) $field['key'];
            $inputs['structured_existing_images'][$fieldKey] = trim((string) ($decoded[$fieldKey] ?? ''));
        }

        if ($decoded === [] && $section->content !== null) {
            $rawContent = trim($section->content);
            if ($rawContent !== '') {
                if ($section->section_type === 'about_section' && $this->pageContext($page) === 'stories_landing') {
                    $inputs['structured']['body'] = $rawContent;
                }

                if ($section->section_type === 'about_us' && $this->pageContext($page) === 'stories_detail') {
                    $inputs['structured']['paragraphThree'] = $rawContent;
                }
            }
        }

        return $inputs;
    }

    /**
     * @return array<string, mixed>
     */
    private function collectInputs(?Page $page, ?PageSection $existingSection, bool $storeUploads = true): array
    {
        $sectionType = trim((string) ($_POST['section_type'] ?? $existingSection?->section_type ?? ''));
        $inputs = [
            'section_type' => $sectionType,
            'title' => trim((string) ($_POST['title'] ?? '')),
            'subtitle' => trim((string) ($_POST['subtitle'] ?? '')),
            'label_text' => trim((string) ($_POST['label_text'] ?? '')),
            'content' => trim((string) ($_POST['content'] ?? '')),
            'button_text' => trim((string) ($_POST['button_text'] ?? '')),
            'button_url' => trim((string) ($_POST['button_url'] ?? '')),
            'image_url' => trim((string) ($_POST['existing_image_url'] ?? $existingSection?->image_url ?? '')),
            'sort_order' => trim((string) ($_POST['sort_order'] ?? (string) ($existingSection?->sort_order ?? '0'))),
            'is_visible' => isset($_POST['is_visible']) ? '1' : '0',
            'structured' => [],
            'structured_existing_images' => [],
        ];

        $context = $page !== null ? $this->pageContext($page) : 'generic';
        $schema = $this->sectionSchema($context, $sectionType);
        $postedStructured = $_POST['structured'] ?? [];

        foreach ($schema['fields'] as $field) {
            $fieldKey = (string) $field['key'];
            $inputs['structured'][$fieldKey] = trim((string) (($postedStructured[$fieldKey] ?? '')));
        }

        foreach ($schema['imageFields'] as $field) {
            $fieldKey = (string) $field['key'];
            $inputs['structured_existing_images'][$fieldKey] = trim((string) ($_POST['structured_existing_images'][$fieldKey] ?? ''));
        }

        if ($storeUploads) {
            $uploadedImage = $this->extractUpload('image_file');
            if ($uploadedImage !== null) {
                $inputs['image_url'] = $this->storeUploadedImage($uploadedImage);
            }

            foreach ($schema['imageFields'] as $field) {
                $fieldKey = (string) $field['key'];
                $uploadedStructuredImage = $this->extractNestedUpload('structured_images', $fieldKey);

                if ($uploadedStructuredImage !== null) {
                    $inputs['structured_existing_images'][$fieldKey] = $this->storeUploadedImage($uploadedStructuredImage);
                }
            }
        }

        return $inputs;
    }

    /**
     * @param string[] $sectionTypeOptions
     * @return array<string, string>
     */
    private function validateInputs(Page $page, array $inputs, array $sectionTypeOptions): array
    {
        $errors = [];
        $sectionType = trim((string) ($inputs['section_type'] ?? ''));

        if ($sectionType === '') {
            $errors['section_type'] = 'Please choose a section type.';
        } elseif (!in_array($sectionType, $sectionTypeOptions, true)) {
            $errors['section_type'] = 'This section type is not available for the selected page.';
        }

        if (!preg_match('/^-?\d+$/', (string) ($inputs['sort_order'] ?? ''))) {
            $errors['sort_order'] = 'Sort order must be a whole number.';
        }

        if (mb_strlen((string) ($inputs['title'] ?? '')) > 255) {
            $errors['title'] = 'Title cannot be longer than 255 characters.';
        }

        if (mb_strlen((string) ($inputs['subtitle'] ?? '')) > 255) {
            $errors['subtitle'] = 'Subtitle cannot be longer than 255 characters.';
        }

        if (mb_strlen((string) ($inputs['label_text'] ?? '')) > 255) {
            $errors['label_text'] = 'Label text cannot be longer than 255 characters.';
        }

        if (mb_strlen((string) ($inputs['button_text'] ?? '')) > 255) {
            $errors['button_text'] = 'Button text cannot be longer than 255 characters.';
        }

        if (mb_strlen((string) ($inputs['button_url'] ?? '')) > 255) {
            $errors['button_url'] = 'Button URL cannot be longer than 255 characters.';
        }

        if (($inputs['button_url'] ?? '') !== '' && !$this->isValidUrlPath((string) $inputs['button_url'])) {
            $errors['button_url'] = 'Button URL must be a valid relative path or full URL.';
        }

        $schema = $this->sectionSchema($this->pageContext($page), $sectionType);

        foreach ($schema['fields'] as $field) {
            $fieldKey = (string) $field['key'];
            $fieldLabel = (string) $field['label'];
            $fieldValue = trim((string) ($inputs['structured'][$fieldKey] ?? ''));
            $maxLength = (int) ($field['maxLength'] ?? 2000);

            if (($field['required'] ?? false) && $fieldValue === '') {
                $errors['structured.' . $fieldKey] = $fieldLabel . ' is required.';
            }

            if ($fieldValue !== '' && mb_strlen($fieldValue) > $maxLength) {
                $errors['structured.' . $fieldKey] = $fieldLabel . ' cannot be longer than ' . $maxLength . ' characters.';
            }

            if (($field['kind'] ?? 'text') === 'url' && $fieldValue !== '' && !$this->isValidUrlPath($fieldValue)) {
                $errors['structured.' . $fieldKey] = $fieldLabel . ' must be a valid relative path or full URL.';
            }
        }

        foreach ($schema['imageFields'] as $field) {
            $fieldKey = (string) $field['key'];
            $fieldLabel = (string) $field['label'];
            $fieldValue = trim((string) ($inputs['structured_existing_images'][$fieldKey] ?? ''));

            if (($field['required'] ?? false) && $fieldValue === '') {
                $errors['structured.' . $fieldKey] = $fieldLabel . ' is required.';
            }
        }

        return $errors;
    }

    private function buildSectionFromInputs(Page $page, ?PageSection $existingSection, array $inputs): PageSection
    {
        $sectionType = trim((string) $inputs['section_type']);
        $schema = $this->sectionSchema($this->pageContext($page), $sectionType);
        $content = $this->buildStoredContent($schema, $inputs, $existingSection?->content);

        return new PageSection(
            id: $existingSection?->id,
            page_id: $page->id ?? 0,
            section_type: $sectionType,
            title: $this->nullable(trim((string) ($inputs['title'] ?? ''))),
            content: $content,
            image_url: $this->nullable(trim((string) ($inputs['image_url'] ?? ''))),
            sort_order: (int) ($inputs['sort_order'] ?? 0),
            is_visible: ($inputs['is_visible'] ?? '0') === '1',
            button_text: $this->nullable(trim((string) ($inputs['button_text'] ?? ''))),
            button_url: $this->nullable(trim((string) ($inputs['button_url'] ?? ''))),
            subtitle: $this->nullable(trim((string) ($inputs['subtitle'] ?? ''))),
            label_text: $this->nullable(trim((string) ($inputs['label_text'] ?? ''))),
            data: $existingSection?->data ?? [],
        );
    }

    /**
     * @param array<string, mixed> $schema
     */
    private function buildStoredContent(array $schema, array $inputs, ?string $existingContent): ?string
    {
        $hasStructuredFields = $schema['fields'] !== [] || $schema['imageFields'] !== [];

        if (!$hasStructuredFields) {
            return $this->nullable(trim((string) ($inputs['content'] ?? '')));
        }

        $payload = $this->decodeJsonObject($existingContent);

        foreach ($schema['fields'] as $field) {
            $fieldKey = (string) $field['key'];
            $payload[$fieldKey] = trim((string) ($inputs['structured'][$fieldKey] ?? ''));
        }

        foreach ($schema['imageFields'] as $field) {
            $fieldKey = (string) $field['key'];
            $payload[$fieldKey] = trim((string) ($inputs['structured_existing_images'][$fieldKey] ?? ''));
        }

        if (($schema['preserveRawContent'] ?? false) && trim((string) ($inputs['content'] ?? '')) !== '') {
            $payload['body'] = trim((string) $inputs['content']);
        }

        $payload = $this->pruneEmptyValues($payload);

        return $payload === [] ? null : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /**
     * @return array<string, mixed>
     */
    private function sectionSchema(string $context, string $sectionType): array
    {
        $default = [
            'showTitle' => true,
            'showContent' => true,
            'showImageUpload' => in_array($sectionType, self::BASIC_IMAGE_SECTION_TYPES, true),
            'showButton' => in_array($sectionType, ['jazz_card', 'yummy_card', 'dance_card', 'stories_card', 'history_card', 'stories', 'history'], true),
            'showLabelText' => false,
            'showSubtitle' => in_array($sectionType, ['hero', 'hero_banner', 'event_hero'], true),
            'preserveRawContent' => false,
            'fields' => [],
            'imageFields' => [],
        ];

        if (in_array($context, ['home', 'stories_landing'], true) && $sectionType === 'hero_banner') {
            return [
                'showTitle' => true,
                'showContent' => false,
                'showImageUpload' => true,
                'showButton' => false,
                'showLabelText' => false,
                'showSubtitle' => false,
                'preserveRawContent' => false,
                'fields' => [
                    ['key' => 'eyebrow', 'label' => 'Eyebrow', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'subline', 'label' => 'Subline', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'subtitle', 'label' => 'Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'imageAlt', 'label' => 'Image Alt Text', 'type' => 'text', 'maxLength' => 255],
                ],
                'imageFields' => [],
            ];
        }

        if ($context === 'stories_landing' && $sectionType === 'about_section') {
            return [
                'showTitle' => true,
                'showContent' => false,
                'showImageUpload' => true,
                'showButton' => false,
                'showLabelText' => false,
                'showSubtitle' => false,
                'preserveRawContent' => false,
                'fields' => [
                    ['key' => 'chipLabel', 'label' => 'Chip Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'body', 'label' => 'Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'paragraphOne', 'label' => 'Paragraph One', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'paragraphTwo', 'label' => 'Paragraph Two', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'mainImageCaption', 'label' => 'Main Image Caption', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'buttonLabel', 'label' => 'Primary Button Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'buttonHref', 'label' => 'Primary Button URL', 'type' => 'text', 'kind' => 'url', 'maxLength' => 255],
                    ['key' => 'secondaryButtonLabel', 'label' => 'Secondary Button Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'secondaryButtonHref', 'label' => 'Secondary Button URL', 'type' => 'text', 'kind' => 'url', 'maxLength' => 255],
                    ['key' => 'expectTitle', 'label' => 'What To Expect Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'expectBody', 'label' => 'What To Expect Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'budgetTitle', 'label' => 'Budget Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'budgetBody', 'label' => 'Budget Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'imageAlt', 'label' => 'Main Image Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage1Alt', 'label' => 'Gallery Image 1 Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage2Alt', 'label' => 'Gallery Image 2 Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage3Alt', 'label' => 'Gallery Image 3 Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage4Alt', 'label' => 'Gallery Image 4 Alt Text', 'type' => 'text', 'maxLength' => 255],
                ],
                'imageFields' => [
                    ['key' => 'galleryImage1', 'label' => 'Gallery Image 1'],
                    ['key' => 'galleryImage2', 'label' => 'Gallery Image 2'],
                    ['key' => 'galleryImage3', 'label' => 'Gallery Image 3'],
                    ['key' => 'galleryImage4', 'label' => 'Gallery Image 4'],
                ],
            ];
        }

        if ($context === 'stories_landing' && $sectionType === 'story_cards') {
            return [
                'showTitle' => true,
                'showContent' => false,
                'showImageUpload' => false,
                'showButton' => false,
                'showLabelText' => false,
                'showSubtitle' => false,
                'preserveRawContent' => false,
                'fields' => [
                    ['key' => 'introBody', 'label' => 'Intro Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'filtersLabel', 'label' => 'Filters Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'filtersCsv', 'label' => 'Filters (comma separated)', 'type' => 'text', 'maxLength' => 500],
                    ['key' => 'promoTitle', 'label' => 'Promo Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'promoBody', 'label' => 'Promo Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'promoButtonLabel', 'label' => 'Promo Button Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'promoButtonHref', 'label' => 'Promo Button URL', 'type' => 'text', 'kind' => 'url', 'maxLength' => 255],
                ],
                'imageFields' => [],
            ];
        }

        if ($context === 'stories_detail' && $sectionType === 'about_us') {
            return [
                'showTitle' => true,
                'showContent' => false,
                'showImageUpload' => true,
                'showButton' => false,
                'showLabelText' => false,
                'showSubtitle' => false,
                'preserveRawContent' => false,
                'fields' => [
                    ['key' => 'cardMeta', 'label' => 'Card Meta', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'backLabel', 'label' => 'Back Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'backHref', 'label' => 'Back URL', 'type' => 'text', 'kind' => 'url', 'maxLength' => 255],
                    ['key' => 'paragraphOne', 'label' => 'Paragraph One', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'paragraphTwo', 'label' => 'Paragraph Two', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'paragraphThree', 'label' => 'Paragraph Three', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'imageCaption', 'label' => 'Hero Image Caption', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'reserveLabel', 'label' => 'Reserve Button Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'reserveHref', 'label' => 'Reserve Button URL', 'type' => 'text', 'kind' => 'url', 'maxLength' => 255],
                    ['key' => 'leftInfoTitle', 'label' => 'Left Info Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'leftInfoBody', 'label' => 'Left Info Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'leftInfoNote', 'label' => 'Left Info Note', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'rightInfoTitle', 'label' => 'Right Info Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'rightInfoBody', 'label' => 'Right Info Body', 'type' => 'textarea', 'maxLength' => 2000],
                    ['key' => 'highlightsTitle', 'label' => 'Highlights Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'highlight1Title', 'label' => 'Highlight 1 Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'highlight1Body', 'label' => 'Highlight 1 Body', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'highlight2Title', 'label' => 'Highlight 2 Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'highlight2Body', 'label' => 'Highlight 2 Body', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'highlight3Title', 'label' => 'Highlight 3 Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'highlight3Body', 'label' => 'Highlight 3 Body', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'mediaLeftTitle', 'label' => 'Left Media Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'mediaLeftImageAlt', 'label' => 'Left Media Image Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'previewTitle', 'label' => 'Preview Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'previewMeta', 'label' => 'Preview Meta', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'previewTipPrimary', 'label' => 'Preview Tip Title', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'previewTipSecondary', 'label' => 'Preview Tip Body', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'previewPlayLabel', 'label' => 'Preview Play Label', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'mediaRightTitle', 'label' => 'Right Media Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'mediaRightImageAlt', 'label' => 'Right Media Image Alt Text', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'scheduleIntro', 'label' => 'Schedule Intro', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'scheduleNote', 'label' => 'Schedule Note', 'type' => 'textarea', 'maxLength' => 1000],
                    ['key' => 'scheduleDayLabel', 'label' => 'Schedule Day Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'scheduleTimeLabel', 'label' => 'Schedule Time Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'scheduleLanguageLabel', 'label' => 'Schedule Language Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'scheduleLocationLabel', 'label' => 'Schedule Location Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'schedulePriceLabel', 'label' => 'Schedule Price Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'scheduleActionLabel', 'label' => 'Schedule Action Label', 'type' => 'text', 'maxLength' => 60],
                    ['key' => 'galleryTitle', 'label' => 'Gallery Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'imageAlt', 'label' => 'Hero Image Alt Text', 'type' => 'text', 'maxLength' => 255],
                ],
                'imageFields' => [
                    ['key' => 'highlight1Image', 'label' => 'Highlight 1 Image'],
                    ['key' => 'highlight2Image', 'label' => 'Highlight 2 Image'],
                    ['key' => 'highlight3Image', 'label' => 'Highlight 3 Image'],
                    ['key' => 'mediaLeftImage', 'label' => 'Left Media Image'],
                    ['key' => 'mediaRightImage', 'label' => 'Right Media Image'],
                ],
            ];
        }

        if ($context === 'stories_detail' && $sectionType === 'gallery') {
            return [
                'showTitle' => true,
                'showContent' => false,
                'showImageUpload' => false,
                'showButton' => false,
                'showLabelText' => false,
                'showSubtitle' => false,
                'preserveRawContent' => false,
                'fields' => [
                    ['key' => 'galleryTitle', 'label' => 'Gallery Title', 'type' => 'text', 'maxLength' => 120],
                    ['key' => 'galleryImage1Caption', 'label' => 'Gallery Image 1 Caption', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage2Caption', 'label' => 'Gallery Image 2 Caption', 'type' => 'text', 'maxLength' => 255],
                    ['key' => 'galleryImage3Caption', 'label' => 'Gallery Image 3 Caption', 'type' => 'text', 'maxLength' => 255],
                ],
                'imageFields' => [
                    ['key' => 'galleryImage1', 'label' => 'Gallery Image 1'],
                    ['key' => 'galleryImage2', 'label' => 'Gallery Image 2'],
                    ['key' => 'galleryImage3', 'label' => 'Gallery Image 3'],
                ],
            ];
        }

        return $default;
    }

    /**
     * @return string[]
     */
    private function sectionTypeOptionsForPage(Page $page): array
    {
        $defaults = match ($this->pageContext($page)) {
            'home' => [
                'hero',
                'stats',
                'about',
                'explore',
                'explore_tile_a',
                'explore_tile_b',
                'explore_tile_c',
                'explore_tile_d',
                'history',
                'stories',
                'hero_banner',
                'about_section',
                'jazz_card',
                'yummy_card',
                'dance_card',
                'stories_card',
                'history_card',
            ],
            'stories_landing' => ['hero_banner', 'about_section', 'how_it_works', 'story_cards'],
            'stories_detail' => ['hero', 'about_us', 'gallery'],
            'jazz_landing' => ['hero_banner', 'about_section', 'artist_overview', 'festival_passes'],
            'jazz_detail' => ['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery'],
            'yummy_landing' => ['hero_banner', 'about_section', 'how_it_works', 'restaurant_cards'],
            'yummy_detail' => ['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery'],
            'dance_landing' => ['hero_banner', 'about_section', 'artists_section', 'program_section', 'passes_section'],
            default => [],
        };

        $existingTypes = array_map(
            static fn(PageSection $section): string => $section->section_type,
            $page->sections
        );

        $options = array_values(array_unique(array_filter([...$existingTypes, ...$defaults])));
        sort($options);

        return $options;
    }

    private function pageContext(Page $page): string
    {
        $slug = strtolower(trim((string) ($page->slug ?? '')));
        $eventType = strtolower(trim((string) $page->eventType));
        $hasEvent = $page->event_id !== null;

        if ($slug === 'home' || ($slug === '' && !$hasEvent && $eventType === '')) {
            return 'home';
        }

        if ($eventType === 'stories') {
            return $hasEvent ? 'stories_detail' : 'stories_landing';
        }

        if ($eventType === 'jazz') {
            return $hasEvent ? 'jazz_detail' : 'jazz_landing';
        }

        if ($eventType === 'yummy') {
            return $hasEvent ? 'yummy_detail' : 'yummy_landing';
        }

        if ($eventType === 'dance') {
            return $hasEvent ? 'dance_detail' : 'dance_landing';
        }

        if ($eventType === 'history') {
            return $hasEvent ? 'history_detail' : 'history_landing';
        }

        return 'generic';
    }

    private function requirePage(int $pageId): Page
    {
        $page = $this->cmsPageService->getPageById($pageId);

        if ($page === null) {
            throw new RuntimeException('The selected page could not be found.');
        }

        return $page;
    }

    private function requireSection(int $sectionId): PageSection
    {
        $section = $this->cmsPageService->getSectionById($sectionId);

        if ($section === null) {
            throw new RuntimeException('The selected section could not be found.');
        }

        return $section;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonObject(?string $value): array
    {
        $trimmed = trim((string) $value);

        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function pruneEmptyValues(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $payload[$key] = $this->pruneEmptyValues($value);

                if ($payload[$key] === []) {
                    unset($payload[$key]);
                }

                continue;
            }

            if ($value === null || trim((string) $value) === '') {
                unset($payload[$key]);
            }
        }

        return $payload;
    }

    private function nullable(string $value): ?string
    {
        return $value !== '' ? $value : null;
    }

    private function pageDisplayTitle(Page $page): string
    {
        $title = trim((string) ($page->title ?? ''));

        if ($title !== '') {
            return $title;
        }

        $slug = trim((string) ($page->slug ?? ''));

        if ($slug !== '') {
            return $slug;
        }

        return 'Page #' . (int) ($page->id ?? 0);
    }

    private function resolvePublicImagePath(string $path): string
    {
        $trimmed = trim($path);

        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        $publicRoot = dirname(__DIR__, 3) . '/public';
        $candidates = [
            '/uploads/' . ltrim($trimmed, '/'),
            '/assets/media/' . ltrim($trimmed, '/'),
            '/assets/story/' . ltrim($trimmed, '/'),
            '/assets/jazz/' . ltrim($trimmed, '/'),
            '/assets/yummy/' . ltrim($trimmed, '/'),
            '/assets/dance/' . ltrim($trimmed, '/'),
            '/assets/history/' . ltrim($trimmed, '/'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($publicRoot . $candidate)) {
                return $candidate;
            }
        }

        return '/uploads/' . ltrim($trimmed, '/');
    }

    private function isValidUrlPath(string $value): bool
    {
        if ($value === '') {
            return true;
        }

        if (str_starts_with($value, '/')) {
            return true;
        }

        return filter_var($value, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * @return array{name: string, type: string, tmp_name: string, error: int, size: int}|null
     */
    private function extractUpload(string $key): ?array
    {
        if (!isset($_FILES[$key]) || !is_array($_FILES[$key])) {
            return null;
        }

        $file = $_FILES[$key];
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return [
            'name' => (string) ($file['name'] ?? ''),
            'type' => (string) ($file['type'] ?? ''),
            'tmp_name' => (string) ($file['tmp_name'] ?? ''),
            'error' => $error,
            'size' => (int) ($file['size'] ?? 0),
        ];
    }

    /**
     * @return array{name: string, type: string, tmp_name: string, error: int, size: int}|null
     */
    private function extractNestedUpload(string $group, string $key): ?array
    {
        if (!isset($_FILES[$group]) || !is_array($_FILES[$group])) {
            return null;
        }

        $files = $_FILES[$group];
        $error = (int) ($files['error'][$key] ?? UPLOAD_ERR_NO_FILE);

        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return [
            'name' => (string) ($files['name'][$key] ?? ''),
            'type' => (string) ($files['type'][$key] ?? ''),
            'tmp_name' => (string) ($files['tmp_name'][$key] ?? ''),
            'error' => $error,
            'size' => (int) ($files['size'][$key] ?? 0),
        ];
    }

    /**
     * @param array{name: string, type: string, tmp_name: string, error: int, size: int} $file
     */
    private function storeUploadedImage(array $file): string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed. Please try again.');
        }

        if ($file['size'] <= 0 || $file['size'] > 5 * 1024 * 1024) {
            throw new RuntimeException('Images must be smaller than 5 MB.');
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file['tmp_name']);
        $extension = self::IMAGE_MIME_TO_EXTENSION[$mimeType] ?? null;

        if ($extension === null) {
            throw new RuntimeException('Only JPG, PNG, WEBP, GIF, and SVG images are allowed.');
        }

        $uploadDirectory = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0775, true) && !is_dir($uploadDirectory)) {
            throw new RuntimeException('Unable to create the upload directory.');
        }

        $fileName = 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $uploadDirectory . '/' . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            throw new RuntimeException('The uploaded image could not be saved.');
        }

        return '/uploads/' . $fileName;
    }

    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
