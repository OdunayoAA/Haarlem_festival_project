<?php

namespace App\Models\Cms;

final class CmsSectionSchema
{
    /**
     * @param CmsSectionFieldDefinition[] $fields
     * @param CmsSectionImageFieldDefinition[] $imageFields
     */
    public function __construct(
        public readonly bool $showTitle,
        public readonly bool $showContent,
        public readonly bool $showImageUpload,
        public readonly bool $showButton,
        public readonly bool $showLabelText,
        public readonly bool $showSubtitle,
        public readonly bool $preserveRawContent,
        public readonly bool $contentUsesTextEditor = false,
        public readonly array $fields = [],
        public readonly array $imageFields = [],
        public readonly bool $replaceStructuredPayload = false,
        public readonly string $formNotice = '',
        public readonly bool $showButtonUrl = true,
        public readonly string $buttonTextLabel = 'Button Text',
        public readonly string $buttonUrlLabel = 'Button URL',
    ) {}
}