<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Cms\CmsSectionSchema;
use App\Models\Page;
use App\Models\PageSection;

final class CmsSectionFormMapper
{
    public function __construct(
        private CmsSectionContentMapper $contentMapper = new CmsSectionContentMapper(),
    ) {}

    // Builds the generic section form state from the shared page context and typed section form data.
    public function mapFormState(Page $page, ?PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors, string $heading, string $formAction, array $sectionTypeOptions, CmsSectionSchema $schema, string $context, string $currentImagePreviewUrl): CmsSectionFormState
    {
        return new CmsSectionFormState(
            page: $page,
            section: $section,
            input: $input,
            errors: $errors,
            heading: $heading,
            formAction: $formAction,
            sectionTypeOptions: $sectionTypeOptions,
            schema: $schema,
            eventContext: $context,
            currentImagePreviewUrl: $currentImagePreviewUrl,
        );
    }

    // Builds the typed section input state from one stored section and the selected section type.
    public function mapInputFromSection(Page $page, PageSection $section, string $selectedSectionType, CmsSectionSchema $schema, string $context): CmsSectionFormInput
    {
        $decoded = $this->contentMapper->decodeJsonObject($section->content);
        $structuredValues = [];
        $structuredImagePaths = [];

        foreach ($schema->fields as $field) {
            $fieldValue = trim((string) ($decoded[$field->key] ?? ''));
            $structuredValues[$field->key] = $field->kind === 'url'
                ? $this->normalizeSectionUrl($context, $selectedSectionType, $fieldValue, $field->key)
                : $fieldValue;
        }

        foreach ($schema->imageFields as $field) {
            $structuredImagePaths[$field->key] = trim((string) ($decoded[$field->key] ?? ''));
        }

        if ($decoded === [] && $section->content !== null && $selectedSectionType === 'about_section' && $context === 'stories_landing') {
            $rawContent = trim($section->content);
            if ($rawContent !== '') {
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
            buttonUrl: $this->normalizeSectionUrl($context, $selectedSectionType, trim((string) ($section->button_url ?? ''))),
            imageUrl: trim((string) ($section->image_url ?? '')),
            sortOrder: (string) ($section->sort_order ?? 0),
            isVisible: (bool) ($section->is_visible ?? true),
            structuredValues: $structuredValues,
            structuredImagePaths: $structuredImagePaths,
        );
    }

    // Builds the typed section input state from the submitted request and upload values.
    public function mapInputFromRequest(Page $page, ?PageSection $existingSection, array $request, array $files, CmsSectionSchema $schema, string $context, CmsSectionUploadMapper $uploadMapper, bool $storeUploads): CmsSectionFormInput
    {
        $sectionType = trim((string) ($request['section_type'] ?? $existingSection?->section_type ?? ''));
        $structuredValues = [];

        foreach ($schema->fields as $field) {
            $value = trim((string) ($request['structured'][$field->key] ?? ''));
            $structuredValues[$field->key] = $field->kind === 'url'
                ? $this->normalizeSectionUrl($context, $sectionType, $value, $field->key)
                : $value;
        }

        $structuredImagePaths = [];
        foreach ($schema->imageFields as $field) {
            $structuredImagePaths[$field->key] = trim((string) ($request['structured_existing_images'][$field->key] ?? ''));
        }

        $imageUrl = trim((string) ($request['existing_image_url'] ?? $existingSection?->image_url ?? ''));
        $imageUpload = $storeUploads ? $uploadMapper->extractUpload($files, 'image_file') : new \App\Models\Cms\CmsUploadedFile();

        if ($storeUploads && $imageUpload->hasUpload()) {
            $imageUrl = $uploadMapper->storeUploadedImage($imageUpload);
        }

        if ($storeUploads) {
            foreach ($schema->imageFields as $field) {
                $uploadedStructuredImage = $uploadMapper->extractNestedUpload($files, 'structured_images', $field->key);
                if ($uploadedStructuredImage->hasUpload()) {
                    $structuredImagePaths[$field->key] = $uploadMapper->storeUploadedImage($uploadedStructuredImage);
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
            buttonUrl: $this->normalizeSectionUrl($context, $sectionType, trim((string) ($request['button_url'] ?? ''))),
            imageUrl: $imageUrl,
            sortOrder: trim((string) ($request['sort_order'] ?? (string) ($existingSection?->sort_order ?? '0'))),
            isVisible: isset($request['is_visible']),
            structuredValues: $structuredValues,
            structuredImagePaths: $structuredImagePaths,
            imageUpload: $imageUpload,
        );
    }

    // Builds the stored shared page section from the typed generic section form input.
    public function mapSection(Page $page, ?PageSection $existingSection, CmsSectionFormInput $input, CmsSectionSchema $schema): PageSection
    {
        return new PageSection(
            id: $existingSection?->id,
            page_id: $page->id ?? 0,
            section_type: $input->sectionType,
            title: $this->contentMapper->nullable($input->title),
            content: $this->contentMapper->buildStoredContent($schema, $input, $existingSection?->content),
            image_url: $this->contentMapper->nullable($input->imageUrl),
            sort_order: (int) $input->sortOrder,
            is_visible: $input->isVisible,
            button_text: $this->contentMapper->nullable($input->buttonText),
            button_url: $this->contentMapper->nullable($input->buttonUrl),
            subtitle: $this->contentMapper->nullable($input->subtitle),
            label_text: $this->contentMapper->nullable($input->labelText),
            data: $existingSection?->data ?? [],
        );
    }

    // Normalizes legacy Story landing anchors into the relative URLs accepted by the generic CMS.
    private function normalizeSectionUrl(string $context, string $sectionType, string $value, ?string $fieldKey = null): string
    {
        $trimmed = trim($value);
        if ($trimmed === '' || $context !== 'stories_landing') {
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
}