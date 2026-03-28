<?php

namespace App\ViewModels\Admin\PageSections;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Cms\CmsSectionImageFieldDefinition;

final class PageSectionEditViewModel
{
    /**
     * @param array<int, array<string, mixed>> $structuredFields
     * @param array<int, array<string, mixed>> $structuredImageFields
     */
    public function __construct(
        public readonly int $id,
        public readonly int $pageId,
        public readonly string $pageContentUrl,
        public readonly string $backUrl,
        public readonly string $backLabel,
        public readonly string $sectionType,
        public readonly string $eventType,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $inputs,
        public readonly array $errors,
        public readonly array $sectionTypeOptions,
        public readonly bool $showTitle,
        public readonly bool $showContent,
        public readonly bool $showContentEditor,
        public readonly bool $showImageUpload,
        public readonly bool $showButton,
        public readonly bool $showButtonUrl,
        public readonly string $buttonTextLabel,
        public readonly string $buttonUrlLabel,
        public readonly bool $showLabelText,
        public readonly bool $showSubtitle,
        public readonly string $formNotice,
        public readonly string $currentImagePreviewUrl,
        public readonly array $structuredFields,
        public readonly array $structuredImageFields,
    ) {}

    // Builds the page-section edit viewmodel from the typed generic section form state.
    public static function fromState(CmsSectionFormState $state): self
    {
        $structuredFields = array_map(
            static function (CmsSectionFieldDefinition $field) use ($state): array {
                return [
                    'key' => $field->key,
                    'label' => $field->label,
                    'type' => $field->type,
                    'kind' => $field->kind,
                    'usesTextEditor' => $field->usesTextEditor(),
                    'value' => $state->input->structuredValue($field->key),
                ];
            },
            $state->schema->fields,
        );

        $structuredImageFields = array_map(
            static function (CmsSectionImageFieldDefinition $field) use ($state): array {
                $storedValue = $state->input->structuredImagePath($field->key);

                return [
                    'key' => $field->key,
                    'label' => $field->label,
                    'currentValue' => $storedValue,
                    'currentPreviewUrl' => self::resolvePublicMediaPath($storedValue),
                    'storageKind' => $field->storageKind,
                    'accept' => $field->accept,
                ];
            },
            $state->schema->imageFields,
        );

        return new self(
            id: (int) ($state->section?->id ?? 0),
            pageId: (int) ($state->page->id ?? 0),
            pageContentUrl: '/admin/pages/' . (int) ($state->page->id ?? 0) . '/edit',
            backUrl: '/admin/pages/' . (int) ($state->page->id ?? 0) . '/edit',
            backLabel: 'Back to Page',
            sectionType: $state->input->sectionType,
            eventType: $state->eventContext,
            heading: $state->heading,
            formAction: $state->formAction,
            inputs: [
                'section_type' => $state->input->sectionType,
                'title' => $state->input->title,
                'subtitle' => $state->input->subtitle,
                'label_text' => $state->input->labelText,
                'content' => $state->input->content,
                'button_text' => $state->input->buttonText,
                'button_url' => $state->input->buttonUrl,
                'image_url' => $state->input->imageUrl,
                'sort_order' => $state->input->sortOrder,
            ],
            errors: self::buildErrors($state),
            sectionTypeOptions: $state->sectionTypeOptions,
            showTitle: $state->schema->showTitle,
            showContent: $state->schema->showContent,
            showContentEditor: $state->schema->contentUsesTextEditor,
            showImageUpload: $state->schema->showImageUpload,
            showButton: $state->schema->showButton,
            showButtonUrl: $state->schema->showButtonUrl,
            buttonTextLabel: $state->schema->buttonTextLabel,
            buttonUrlLabel: $state->schema->buttonUrlLabel,
            showLabelText: $state->schema->showLabelText,
            showSubtitle: $state->schema->showSubtitle,
            formNotice: $state->schema->formNotice,
            currentImagePreviewUrl: $state->currentImagePreviewUrl,
            structuredFields: $structuredFields,
            structuredImageFields: $structuredImageFields,
        );
    }

    // Builds the render-ready generic section error map from the typed section error bag.
    private static function buildErrors(CmsSectionFormState $state): array
    {
        $errors = [
            'form' => $state->errors->form,
            'section_type' => $state->errors->sectionType,
            'sort_order' => $state->errors->sortOrder,
            'title' => $state->errors->title,
            'subtitle' => $state->errors->subtitle,
            'label_text' => $state->errors->labelText,
            'button_text' => $state->errors->buttonText,
            'button_url' => $state->errors->buttonUrl,
            'image_file' => $state->errors->imageFile,
        ];

        foreach ($state->errors->structured as $key => $message) {
            $errors['structured.' . $key] = $message;
        }

        return $errors;
    }

    // Resolves the public preview URL used by the generic section media fields.
    private static function resolvePublicMediaPath(string $path): string
    {
        $trimmed = trim($path);
        $publicRoot = dirname(__DIR__, 4) . '/public';
        $candidates = [
            '/uploads/' . ltrim($trimmed, '/'),
            '/assets/homepage/' . ltrim($trimmed, '/'),
            '/assets/media/' . ltrim($trimmed, '/'),
            '/assets/story/' . ltrim($trimmed, '/'),
            '/assets/jazz/' . ltrim($trimmed, '/'),
            '/assets/yummy/' . ltrim($trimmed, '/'),
            '/assets/dance/' . ltrim($trimmed, '/'),
            '/assets/history/' . ltrim($trimmed, '/'),
        ];

        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://') || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        foreach ($candidates as $candidate) {
            if (is_file($publicRoot . $candidate)) {
                return $candidate;
            }
        }

        return '/uploads/' . ltrim($trimmed, '/');
    }
}