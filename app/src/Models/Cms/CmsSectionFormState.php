<?php

namespace App\Models\Cms;

use App\Models\Page;
use App\Models\PageSection;

final class CmsSectionFormState
{
    /**
     * @param string[] $sectionTypeOptions
     */
    public function __construct(
        public readonly Page $page,
        public readonly ?PageSection $section,
        public readonly CmsSectionFormInput $input,
        public readonly CmsSectionFormErrors $errors,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly array $sectionTypeOptions,
        public readonly CmsSectionSchema $schema,
        public readonly string $eventContext,
        public readonly string $currentImagePreviewUrl,
    ) {}
}
