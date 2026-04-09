<?php

namespace App\Services\Admin\Support;

use App\Exceptions\ConflictException;
use App\Exceptions\ValidationException;
use App\Models\Admin\Content\EditableSectionInput;
use App\Models\Database\Content\PageSection;

final class AdminSectionUpdater
{
    public function __construct(private AdminUploadStorage $uploadStorage) {}

    // Builds the submitted fixed-page section rows. //
    public function mapSubmittedSections(mixed $sections, mixed $uploads): array
    {
        $this->guardSubmittedSectionsShape($sections);
        $items = [];
        foreach ($sections as $index => $section) {
            $item = $this->mapSubmittedSection($section, $uploads, (string) $index);
            if ($item !== null) {
                $items[] = $item;
            }
        }
        return $items;
    }

    // Syncs the submitted fixed-page rows onto the stored rows. //
    public function syncSubmittedSections(array $stored, array $posted): void
    {
        $this->guardSectionCount($stored, $posted);
        foreach ($stored as $index => $section) {
            $this->applySubmittedSection($section, $posted[$index]);
        }
    }

    // Guards the submitted fixed-page section collection. //
    private function guardSubmittedSectionsShape(mixed $sections): void
    {
        if (is_array($sections)) {
            return;
        }
        throw new ValidationException('The submitted page content is invalid.');
    }

    // Builds one submitted fixed-page section row. //
    private function mapSubmittedSection(mixed $section, mixed $uploads, string $index): ?EditableSectionInput
    {
        if (!is_array($section)) {
            return null;
        }
        return EditableSectionInput::fromRequest($section, $this->uploadStorage->mapNestedUpload($uploads, $index));
    }

    // Guards the fixed-page section count. //
    private function guardSectionCount(array $stored, array $posted): void
    {
        if (count($stored) === count($posted)) {
            return;
        }
        throw new ConflictException('The fixed section set changed. Please refresh and try again.');
    }

    // Applies one submitted fixed-page row onto one stored row. //
    private function applySubmittedSection(PageSection $section, EditableSectionInput $input): void
    {
        $this->guardIdentity($section, $input);
        $this->applyTextFields($section, $input);
        $this->applyImageAndOrder($section, $input);
    }

    // Guards one fixed-page section identity. //
    private function guardIdentity(PageSection $section, EditableSectionInput $input): void
    {
        if ((int) ($section->id ?? 0) === $input->id && $section->section_type === $input->sectionType) {
            return;
        }
        throw new ConflictException('The fixed section structure cannot be changed from the form.');
    }

    // Applies the editable text fields onto one stored section. //
    private function applyTextFields(PageSection $section, EditableSectionInput $input): void
    {
        $section->title = $this->nullIfBlank($input->title);
        $section->content = $this->nullIfBlank($input->content);
        $section->button_text = $this->nullIfBlank($input->buttonText);
        $section->button_url = $this->nullIfBlank($input->buttonUrl);
        $section->subtitle = $this->nullIfBlank($input->subtitle);
        $section->label_text = $this->nullIfBlank($input->labelText);
    }

    // Applies the image and sort order onto one stored section. //
    private function applyImageAndOrder(PageSection $section, EditableSectionInput $input): void
    {
        $section->image_url = $this->resolveStoredImageUrl($input);
        $section->sort_order = $input->sortOrder;
    }

    // Resolves the stored image value for one fixed-page row. //
    private function resolveStoredImageUrl(EditableSectionInput $input): ?string
    {
        if ($input->imageUpload->isUploaded()) {
            return $this->uploadStorage->storeUploadedFile($input->imageUpload);
        }
        return $this->nullIfBlank($input->imageUrl);
    }

    // Converts one form value into a nullable DB string. //
    private function nullIfBlank(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
