<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Cms\CmsSectionImageFieldDefinition;
use App\Models\Cms\CmsSectionSchema;
use App\Models\Cms\CmsUploadedFile;
use App\Models\Page;
use App\Models\PageSection;
use RuntimeException;

final class CmsSectionFormService implements ICmsSectionFormService
{
    private const BASIC_IMAGE_SECTION_TYPES = [
        'hero', 'hero_banner', 'about_section', 'about_us', 'gallery', 'history', 'stories',
        'jazz_card', 'yummy_card', 'dance_card', 'stories_card', 'history_card',
        'explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d', 'event_hero',
    ];

    private const IMAGE_MIME_TO_EXTENSION = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
        'image/svg+xml' => 'svg',
    ];

    public function __construct(private ?ICmsPageService $cmsPageService = null)
    {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
    }

    // Builds the create-section form state for one shared page.
    public function buildCreateFormState(Page $page, ?string $requestedSectionType = null): CmsSectionFormState
    {
        $sectionTypeOptions = $this->cmsPageService->getSectionTypeOptionsForPage($page);
        $selectedType = $this->resolveSelectedSectionType($sectionTypeOptions, $requestedSectionType, $sectionTypeOptions[0] ?? 'hero_banner');

        return $this->buildFormState(
            page: $page,
            section: null,
            input: CmsSectionFormInput::empty($selectedType),
            errors: CmsSectionFormErrors::empty(),
            heading: 'Create Section',
            formAction: '/admin/pages/' . (int) ($page->id ?? 0) . '/sections/store',
            sectionTypeOptions: $sectionTypeOptions,
        );
    }

    // Builds the create-section form state from submitted input and validation errors.
    public function buildCreateFormStateFromInput(Page $page, CmsSectionFormInput $input, CmsSectionFormErrors $errors): CmsSectionFormState
    {
        return $this->buildFormState(
            page: $page,
            section: null,
            input: $input,
            errors: $errors,
            heading: 'Create Section',
            formAction: '/admin/pages/' . (int) ($page->id ?? 0) . '/sections/store',
            sectionTypeOptions: $this->cmsPageService->getSectionTypeOptionsForPage($page),
        );
    }

    // Builds the edit-section form state for one existing section.
    public function buildEditFormState(Page $page, PageSection $section, ?string $requestedSectionType = null): CmsSectionFormState
    {
        $sectionTypeOptions = $this->cmsPageService->getSectionTypeOptionsForPage($page);
        $selectedType = $this->resolveSelectedSectionType($sectionTypeOptions, $requestedSectionType, $section->section_type);

        return $this->buildFormState(
            page: $page,
            section: $section,
            input: $this->buildInputFromSection($page, $section, $selectedType),
            errors: CmsSectionFormErrors::empty(),
            heading: 'Edit Section ' . (int) ($section->id ?? 0),
            formAction: '/admin/sections/' . (int) ($section->id ?? 0) . '/update',
            sectionTypeOptions: $sectionTypeOptions,
        );
    }

    // Builds the edit-section form state from submitted input and validation errors.
    public function buildEditFormStateFromInput(Page $page, PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors): CmsSectionFormState
    {
        return $this->buildFormState(
            page: $page,
            section: $section,
            input: $input,
            errors: $errors,
            heading: 'Edit Section ' . (int) ($section->id ?? 0),
            formAction: '/admin/sections/' . (int) ($section->id ?? 0) . '/update',
            sectionTypeOptions: $this->cmsPageService->getSectionTypeOptionsForPage($page),
        );
    }

    // Collects the submitted generic section form input, including uploaded files.
    public function collectSubmittedInput(Page $page, ?PageSection $existingSection, array $request, array $files, bool $storeUploads = true): CmsSectionFormInput
    {
        $sectionType = trim((string) ($request['section_type'] ?? $existingSection?->section_type ?? ''));
        $schema = $this->sectionSchema($this->pageContext($page), $sectionType);
        $structuredValues = [];

        foreach ($schema->fields as $field) {
            $value = trim((string) ($request['structured'][$field->key] ?? ''));
            $structuredValues[$field->key] = $field->kind === 'url'
                ? $this->normalizeSectionUrl($page, $sectionType, $value, $field->key)
                : $value;
        }

        $structuredImagePaths = [];
        foreach ($schema->imageFields as $field) {
            $structuredImagePaths[$field->key] = trim((string) ($request['structured_existing_images'][$field->key] ?? ''));
        }

        $imageUrl = trim((string) ($request['existing_image_url'] ?? $existingSection?->image_url ?? ''));
        $imageUpload = $storeUploads ? $this->extractUpload($files, 'image_file') : new CmsUploadedFile();

        if ($storeUploads && $imageUpload->hasUpload()) {
            $imageUrl = $this->storeUploadedImage($imageUpload);
        }

        if ($storeUploads) {
            foreach ($schema->imageFields as $field) {
                $uploadedStructuredImage = $this->extractNestedUpload($files, 'structured_images', $field->key);
                if ($uploadedStructuredImage->hasUpload()) {
                    $structuredImagePaths[$field->key] = $this->storeUploadedImage($uploadedStructuredImage);
                }
            }
        }

        return new CmsSectionFormInput(
            sectionType: $sectionType,
            title: trim((string) ($request['title'] ?? '')),
            subtitle: trim((string) ($request['subtitle'] ?? '')),
            labelText: trim((string) ($request['label_text'] ?? '')),
            content: trim((string) ($request['content'] ?? '')),
            buttonText: trim((string) ($request['button_text'] ?? '')),
            buttonUrl: $this->normalizeSectionUrl($page, $sectionType, trim((string) ($request['button_url'] ?? ''))),
            imageUrl: $imageUrl,
            sortOrder: trim((string) ($request['sort_order'] ?? (string) ($existingSection?->sort_order ?? '0'))),
            isVisible: isset($request['is_visible']),
            structuredValues: $structuredValues,
            structuredImagePaths: $structuredImagePaths,
            imageUpload: $imageUpload,
        );
    }

    // Validates the generic section form against the selected page context and section schema.
    public function validateFormInput(Page $page, CmsSectionFormInput $input): CmsSectionFormErrors
    {
        $sectionTypeOptions = $this->cmsPageService->getSectionTypeOptionsForPage($page);
        $schema = $this->sectionSchema($this->pageContext($page), $input->sectionType);
        $structuredErrors = [];

        $sectionTypeError = '';
        if ($input->sectionType === '') {
            $sectionTypeError = 'Please choose a section type.';
        } elseif (!in_array($input->sectionType, $sectionTypeOptions, true)) {
            $sectionTypeError = 'This section type is not available for the selected page.';
        }

        $sortOrderError = preg_match('/^-?\d+$/', $input->sortOrder) ? '' : 'Sort order must be a whole number.';
        $titleError = mb_strlen($input->title) > 255 ? 'Title cannot be longer than 255 characters.' : '';
        $subtitleError = mb_strlen($input->subtitle) > 255 ? 'Subtitle cannot be longer than 255 characters.' : '';
        $labelTextError = mb_strlen($input->labelText) > 255 ? 'Label text cannot be longer than 255 characters.' : '';
        $buttonTextError = mb_strlen($input->buttonText) > 255 ? 'Button text cannot be longer than 255 characters.' : '';
        $buttonUrlError = '';

        if (mb_strlen($input->buttonUrl) > 255) {
            $buttonUrlError = 'Button URL cannot be longer than 255 characters.';
        } elseif ($input->buttonUrl !== '' && !$this->isValidUrlPath($input->buttonUrl)) {
            $buttonUrlError = 'Button URL must be a valid relative path or full URL.';
        }

        foreach ($schema->fields as $field) {
            $value = $input->structuredValue($field->key);
            if ($field->required && $value === '') {
                $structuredErrors[$field->key] = $field->label . ' is required.';
                continue;
            }
            if ($value !== '' && mb_strlen($value) > $field->maxLength) {
                $structuredErrors[$field->key] = $field->label . ' cannot be longer than ' . $field->maxLength . ' characters.';
                continue;
            }
            if ($field->kind === 'url' && $value !== '' && !$this->isValidUrlPath($value)) {
                $structuredErrors[$field->key] = $field->label . ' must be a valid relative path or full URL.';
            }
        }

        foreach ($schema->imageFields as $field) {
            if ($field->required && $input->structuredImagePath($field->key) === '') {
                $structuredErrors[$field->key] = $field->label . ' is required.';
            }
        }

        return new CmsSectionFormErrors(
            sectionType: $sectionTypeError,
            sortOrder: $sortOrderError,
            title: $titleError,
            subtitle: $subtitleError,
            labelText: $labelTextError,
            buttonText: $buttonTextError,
            buttonUrl: $buttonUrlError,
            structured: $structuredErrors,
        );
    }

    // Builds the stored shared page section from validated generic section form input.
    public function buildSection(Page $page, ?PageSection $existingSection, CmsSectionFormInput $input): PageSection
    {
        $schema = $this->sectionSchema($this->pageContext($page), $input->sectionType);
        $content = $this->buildStoredContent($schema, $input, $existingSection?->content);

        return new PageSection(
            id: $existingSection?->id,
            page_id: $page->id ?? 0,
            section_type: $input->sectionType,
            title: $this->nullable($input->title),
            content: $content,
            image_url: $this->nullable($input->imageUrl),
            sort_order: (int) $input->sortOrder,
            is_visible: $input->isVisible,
            button_text: $this->nullable($input->buttonText),
            button_url: $this->nullable($input->buttonUrl),
            subtitle: $this->nullable($input->subtitle),
            label_text: $this->nullable($input->labelText),
            data: $existingSection?->data ?? [],
        );
    }
    // Builds the generic section form state from the shared page context and typed section form data.
    private function buildFormState(Page $page, ?PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors, string $heading, string $formAction, array $sectionTypeOptions): CmsSectionFormState
    {
        $selectedType = $input->sectionType !== '' ? $input->sectionType : ($section?->section_type ?? '');

        return new CmsSectionFormState(
            page: $page,
            section: $section,
            input: $input,
            errors: $errors,
            heading: $heading,
            formAction: $formAction,
            sectionTypeOptions: $sectionTypeOptions,
            schema: $this->sectionSchema($this->pageContext($page), $selectedType),
            eventContext: $this->pageContext($page),
            currentImagePreviewUrl: $this->resolvePublicImagePath($input->imageUrl),
        );
    }

    // Builds the typed section input state from one stored section and the selected section type.
    private function buildInputFromSection(Page $page, PageSection $section, string $selectedSectionType): CmsSectionFormInput
    {
        $schema = $this->sectionSchema($this->pageContext($page), $selectedSectionType);
        $decoded = $this->decodeJsonObject($section->content);
        $structuredValues = [];
        $structuredImagePaths = [];

        foreach ($schema->fields as $field) {
            $fieldValue = trim((string) ($decoded[$field->key] ?? ''));
            $structuredValues[$field->key] = $field->kind === 'url'
                ? $this->normalizeSectionUrl($page, $selectedSectionType, $fieldValue, $field->key)
                : $fieldValue;
        }

        foreach ($schema->imageFields as $field) {
            $structuredImagePaths[$field->key] = trim((string) ($decoded[$field->key] ?? ''));
        }

        if ($decoded === [] && $section->content !== null) {
            $rawContent = trim($section->content);
            if ($rawContent !== '' && $section->section_type === 'about_section' && $this->pageContext($page) === 'stories_landing') {
                $structuredValues['body'] = $rawContent;
            }
        }

        return new CmsSectionFormInput(
            sectionType: $selectedSectionType,
            title: trim((string) ($section->title ?? '')),
            subtitle: trim((string) ($section->subtitle ?? '')),
            labelText: trim((string) ($section->label_text ?? '')),
            content: trim((string) ($section->content ?? '')),
            buttonText: trim((string) ($section->button_text ?? '')),
            buttonUrl: $this->normalizeSectionUrl($page, $selectedSectionType, trim((string) ($section->button_url ?? ''))),
            imageUrl: trim((string) ($section->image_url ?? '')),
            sortOrder: (string) ($section->sort_order ?? 0),
            isVisible: (bool) ($section->is_visible ?? true),
            structuredValues: $structuredValues,
            structuredImagePaths: $structuredImagePaths,
        );
    }

    // Builds the stored section content payload from the typed generic section input.
    private function buildStoredContent(CmsSectionSchema $schema, CmsSectionFormInput $input, ?string $existingContent): ?string
    {
        $hasStructuredFields = $schema->fields !== [] || $schema->imageFields !== [];

        if (!$hasStructuredFields) {
            return $this->nullable($input->content);
        }

        $payload = $this->decodeJsonObject($existingContent);

        foreach ($schema->fields as $field) {
            $payload[$field->key] = $input->structuredValue($field->key);
        }

        foreach ($schema->imageFields as $field) {
            $payload[$field->key] = $input->structuredImagePath($field->key);
        }

        if ($schema->preserveRawContent && $input->content !== '') {
            $payload['body'] = $input->content;
        }

        $payload = $this->pruneEmptyValues($payload);

        return $payload === [] ? null : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Normalizes legacy Story landing anchors into the relative URLs accepted by the generic CMS.
    private function normalizeSectionUrl(Page $page, string $sectionType, string $value, ?string $fieldKey = null): string
    {
        $trimmed = trim($value);

        if ($trimmed === '' || $this->pageContext($page) !== 'stories_landing') {
            return $trimmed;
        }

        if ($sectionType === 'about_section' && $trimmed === '#story-highlights') {
            return '/stories#story-highlights';
        }

        if ($sectionType === 'story_info' && $fieldKey === 'buttonHref' && $trimmed === '#story-highlights') {
            return '/stories#story-highlights';
        }

        return $trimmed;
    }

    // Loads the generic section schema for the current shared page context and section type.
    private function sectionSchema(string $context, string $sectionType): CmsSectionSchema
    {
        $default = new CmsSectionSchema(
            showTitle: true,
            showContent: true,
            showImageUpload: in_array($sectionType, self::BASIC_IMAGE_SECTION_TYPES, true),
            showButton: in_array($sectionType, ['jazz_card', 'yummy_card', 'dance_card', 'stories_card', 'history_card', 'stories', 'history'], true),
            showLabelText: false,
            showSubtitle: in_array($sectionType, ['hero', 'hero_banner', 'event_hero'], true),
            preserveRawContent: false,
        );

        if (in_array($context, ['home', 'stories_landing'], true) && $sectionType === 'hero_banner') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('eyebrow', 'Eyebrow', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('subline', 'Subline', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('subtitle', 'Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('imageAlt', 'Image Alt Text', 'text', 'text', 255),
                ],
            );
        }

        if ($context === 'stories_landing' && $sectionType === 'about_section') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: true,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('chipLabel', 'Chip Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('body', 'Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphOne', 'Paragraph One', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphTwo', 'Paragraph Two', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('mainImageCaption', 'Main Image Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('imageAlt', 'Main Image Alt Text', 'text', 'text', 255),
                ],
            );
        }

        if ($context === 'stories_landing' && $sectionType === 'story_info') {
            return new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('expectTitle', 'What To Expect Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('expectBody', 'What To Expect Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('budgetTitle', 'Budget Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('budgetBody', 'Budget Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('buttonLabel', 'Schedule Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('buttonHref', 'Schedule Button URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('galleryImage1Alt', 'Gallery Image 1 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage2Alt', 'Gallery Image 2 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage3Alt', 'Gallery Image 3 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage4Alt', 'Gallery Image 4 Alt Text', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('galleryImage1', 'Gallery Image 1'),
                    new CmsSectionImageFieldDefinition('galleryImage2', 'Gallery Image 2'),
                    new CmsSectionImageFieldDefinition('galleryImage3', 'Gallery Image 3'),
                    new CmsSectionImageFieldDefinition('galleryImage4', 'Gallery Image 4'),
                ],
            );
        }

        if ($context === 'stories_landing' && $sectionType === 'story_cards') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('introBody', 'Intro Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('filtersLabel', 'Filters Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('filtersCsv', 'Filters (comma separated)', 'text', 'text', 500),
                    new CmsSectionFieldDefinition('promoTitle', 'Promo Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('promoBody', 'Promo Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('promoButtonLabel', 'Promo Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('promoButtonHref', 'Promo Button URL', 'text', 'url', 255),
                ],
            );
        }
        if ($context === 'stories_detail' && $sectionType === 'hero') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('backLabel', 'Back Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('backHref', 'Back URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('paragraphOne', 'Paragraph One', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphTwo', 'Paragraph Two', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphThree', 'Paragraph Three', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('imageCaption', 'Hero Image Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('reserveLabel', 'Reserve Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('reserveHref', 'Reserve Button URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('imageAlt', 'Hero Image Alt Text', 'text', 'text', 255),
                ],
            );
        }

        if ($context === 'stories_detail' && $sectionType === 'story_info_panels') {
            return new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('leftInfoTitle', 'Left Info Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('leftInfoBody', 'Left Info Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('leftInfoNote', 'Left Info Note', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('rightInfoTitle', 'Right Info Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('rightInfoBody', 'Right Info Body', 'textarea', 'text', 2000),
                ],
            );
        }

        if ($context === 'stories_detail' && $sectionType === 'story_highlights') {
            return new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('highlightsTitle', 'Highlights Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight1Title', 'Highlight 1 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight1Body', 'Highlight 1 Body', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('highlight2Title', 'Highlight 2 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight2Body', 'Highlight 2 Body', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('highlight3Title', 'Highlight 3 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight3Body', 'Highlight 3 Body', 'textarea', 'text', 1000),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('highlight1Image', 'Highlight 1 Image'),
                    new CmsSectionImageFieldDefinition('highlight2Image', 'Highlight 2 Image'),
                    new CmsSectionImageFieldDefinition('highlight3Image', 'Highlight 3 Image'),
                ],
            );
        }

        if ($context === 'stories_detail' && $sectionType === 'story_media_schedule') {
            return new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('mediaLeftTitle', 'Left Media Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaLeftImageAlt', 'Left Media Image Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTitle', 'Preview Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('previewMeta', 'Preview Meta', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTipPrimary', 'Preview Tip Title', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTipSecondary', 'Preview Tip Body', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('previewPlayLabel', 'Preview Play Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaRightTitle', 'Right Media Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaRightImageAlt', 'Right Media Image Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('scheduleIntro', 'Schedule Intro', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('scheduleNote', 'Schedule Note', 'textarea', 'text', 1000),
                    new CmsSectionFieldDefinition('scheduleDayLabel', 'Schedule Day Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleTimeLabel', 'Schedule Time Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleShowLabel', 'Schedule Show Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleLanguageLabel', 'Schedule Language Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleLocationLabel', 'Schedule Location Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('schedulePriceLabel', 'Schedule Price Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleActionLabel', 'Schedule Action Label', 'text', 'text', 60),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('mediaLeftImage', 'Left Media Image'),
                    new CmsSectionImageFieldDefinition('mediaRightImage', 'Right Media Image'),
                ],
            );
        }

        if ($context === 'stories_detail' && $sectionType === 'gallery') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('galleryTitle', 'Gallery Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('galleryImage1Caption', 'Gallery Image 1 Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage2Caption', 'Gallery Image 2 Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage3Caption', 'Gallery Image 3 Caption', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('galleryImage1', 'Gallery Image 1'),
                    new CmsSectionImageFieldDefinition('galleryImage2', 'Gallery Image 2'),
                    new CmsSectionImageFieldDefinition('galleryImage3', 'Gallery Image 3'),
                ],
            );
        }

        return $default;
    }

    // Keeps the selected section type inside the allowed options for the current page context.
    private function resolveSelectedSectionType(array $sectionTypeOptions, ?string $requestedSectionType, string $fallback): string
    {
        $selectedSectionType = trim((string) $requestedSectionType);
        if ($selectedSectionType !== '' && in_array($selectedSectionType, $sectionTypeOptions, true)) {
            return $selectedSectionType;
        }
        if (in_array($fallback, $sectionTypeOptions, true)) {
            return $fallback;
        }
        return $sectionTypeOptions[0] ?? $fallback;
    }

    // Detects the current shared page context used to choose generic section schemas.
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

    // Decodes one stored JSON object used by a structured page section.
    private function decodeJsonObject(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }
        $decoded = json_decode($trimmed, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Removes empty values from one stored structured section payload.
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

    // Converts one empty section string into the nullable DB value the shared tables expect.
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed !== '' ? $trimmed : null;
    }

    // Resolves the public preview URL used by the generic section image fields.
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

    // Validates whether one section button or structured URL is a relative path or full URL.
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

    // Extracts one uploaded file from the raw PHP files array.
    private function extractUpload(array $files, string $key): CmsUploadedFile
    {
        return CmsUploadedFile::fromArray($files[$key] ?? null);
    }

    // Extracts one nested uploaded file from the raw PHP files array.
    private function extractNestedUpload(array $files, string $group, string $key): CmsUploadedFile
    {
        if (!isset($files[$group]) || !is_array($files[$group])) {
            return new CmsUploadedFile();
        }
        return CmsUploadedFile::fromArray([
            'name' => $files[$group]['name'][$key] ?? '',
            'type' => $files[$group]['type'][$key] ?? '',
            'tmp_name' => $files[$group]['tmp_name'][$key] ?? '',
            'error' => $files[$group]['error'][$key] ?? UPLOAD_ERR_NO_FILE,
            'size' => $files[$group]['size'][$key] ?? 0,
        ]);
    }

    // Stores one uploaded image and returns the shared public path used by the CMS.
    private function storeUploadedImage(CmsUploadedFile $file): string
    {
        if ($file->errorCode !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Image upload failed. Please try again.');
        }
        if ($file->size <= 0 || $file->size > 5 * 1024 * 1024) {
            throw new RuntimeException('Images must be smaller than 5 MB.');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = (string) $finfo->file($file->temporaryPath);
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
        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new RuntimeException('The uploaded image could not be saved.');
        }
        return '/uploads/' . $fileName;
    }
}
