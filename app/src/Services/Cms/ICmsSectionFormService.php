<?php

namespace App\Services\Cms;

use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;
use App\Models\PageSection;

interface ICmsSectionFormService
{
    // Builds the create-section form state for one shared page.
    public function buildCreateFormState(Page $page, ?string $requestedSectionType = null): CmsSectionFormState;

    // Builds the create-section form state from submitted input and validation errors.
    public function buildCreateFormStateFromInput(Page $page, CmsSectionFormInput $input, CmsSectionFormErrors $errors): CmsSectionFormState;

    // Builds the edit-section form state for one existing section.
    public function buildEditFormState(Page $page, PageSection $section, ?string $requestedSectionType = null): CmsSectionFormState;

    // Builds the edit-section form state from submitted input and validation errors.
    public function buildEditFormStateFromInput(Page $page, PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors): CmsSectionFormState;

    // Collects the submitted generic section form input, including uploaded files.
    public function collectSubmittedInput(Page $page, ?PageSection $existingSection, array $request, array $files, bool $storeUploads = true): CmsSectionFormInput;

    // Validates the generic section form against the selected page context and section schema.
    public function validateFormInput(Page $page, CmsSectionFormInput $input): CmsSectionFormErrors;

    // Builds the stored shared page section from validated generic section form input.
    public function buildSection(Page $page, ?PageSection $existingSection, CmsSectionFormInput $input): PageSection;
}
