<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionSchema;

final class CmsSectionValidationMapper
{
    // Validates the generic section form against the selected page context and section schema.
    public function validate(CmsSectionFormInput $input, CmsSectionSchema $schema, array $sectionTypeOptions): CmsSectionFormErrors
    {
        $sectionTypeError = '';
        $sortOrderError = preg_match('/^-?\d+$/', $input->sortOrder) ? '' : 'Sort order must be a whole number.';
        $titleError = mb_strlen($input->title) > 255 ? 'Title cannot be longer than 255 characters.' : '';
        $subtitleError = mb_strlen($input->subtitle) > 255 ? 'Subtitle cannot be longer than 255 characters.' : '';
        $labelTextError = mb_strlen($input->labelText) > 255 ? 'Label text cannot be longer than 255 characters.' : '';
        $buttonTextError = $schema->showButton && mb_strlen($input->buttonText) > 255 ? 'Button text cannot be longer than 255 characters.' : '';
        $buttonUrlError = '';
        $structuredErrors = [];

        if ($input->sectionType === '') {
            $sectionTypeError = 'Please choose a section type.';
        } elseif (!in_array($input->sectionType, $sectionTypeOptions, true)) {
            $sectionTypeError = 'This section type is not available for the selected page.';
        }

        if (!$schema->showButton || !$schema->showButtonUrl) {
            $buttonUrlError = '';
        } elseif (mb_strlen($input->buttonUrl) > 255) {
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
            $valueToMeasure = $value;
             // For HTML content, we measure the length of the decoded plain text to allow for basic formatting without penalizing the character count.
            if ($field->kind === 'html') {
                $valueToMeasure = trim(html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }

            if ($value !== '' && mb_strlen($valueToMeasure) > $field->maxLength) {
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

    // Validates whether one section button or structured URL is a relative path or full URL.
    private function isValidUrlPath(string $value): bool
    {
        if ($value === '') {
            return true;
        }

        return str_starts_with($value, '/') || filter_var($value, FILTER_VALIDATE_URL) !== false;
    }
}
