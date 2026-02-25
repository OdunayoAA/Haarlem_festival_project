<?php

namespace App\Repository;

use App\Models\CmsField;
use App\Models\CmsPage;
use App\Models\CmsSection;

interface IStoryRepository
{
    public function getStoryPage(): ?CmsPage;

    /** @return CmsSection[] */
    public function getStorySections(): array;

    /** @return CmsField[] */
    public function getSectionFields(int $sectionId): array;

    public function findMediaPathById(int $mediaId): ?string;

    public function upsertTextField(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $textValue): void;

    public function ensureTextFieldDefault(string $sectionKey, string $fieldKey, ?string $fieldLabel, string $defaultValue): void;
}
