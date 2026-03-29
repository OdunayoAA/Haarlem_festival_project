<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\Cms\Page\CmsPageService;
use App\Services\Cms\Page\ICmsPageService;

final class CmsSectionFormService implements ICmsSectionFormService
{
    private CmsSectionContextMapper $contextMapper;
    private CmsSectionSchemaMapper $schemaMapper;
    private CmsSectionUploadMapper $uploadMapper;
    private CmsSectionValidationMapper $validationMapper;
    private CmsSectionFormMapper $formMapper;

    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        ?CmsSectionContextMapper $contextMapper = null,
        ?CmsSectionSchemaMapper $schemaMapper = null,
        ?CmsSectionUploadMapper $uploadMapper = null,
        ?CmsSectionValidationMapper $validationMapper = null,
        ?CmsSectionFormMapper $formMapper = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
        $this->contextMapper = $contextMapper ?? new CmsSectionContextMapper();
        $this->schemaMapper = $schemaMapper ?? new CmsSectionSchemaMapper();
        $this->uploadMapper = $uploadMapper ?? new CmsSectionUploadMapper();
        $this->validationMapper = $validationMapper ?? new CmsSectionValidationMapper();
        $this->formMapper = $formMapper ?? new CmsSectionFormMapper();
    }

    // Builds the edit-section form state with the context, schema, and form mappers.
    public function buildEditFormState(Page $page, PageSection $section, ?string $requestedSectionType = null): CmsSectionFormState
    {
        $sectionTypeOptions = $this->cmsPageService->getSectionTypeOptionsForPage($page);
        $selectedType = $this->contextMapper->resolveSelectedSectionType($sectionTypeOptions, $requestedSectionType, $section->section_type);
        $context = $this->contextMapper->resolvePageContext($page);
        $schema = $this->schemaMapper->map($context, $selectedType);
        $input = $this->formMapper->mapInputFromSection($page, $section, $selectedType, $schema, $context);

        return $this->formMapper->mapFormState($page, $section, $input, CmsSectionFormErrors::empty(), 'Edit Content Block ' . (int) ($section->id ?? 0), '/admin/pages/' . (int) ($page->id ?? 0) . '/update', $sectionTypeOptions, $schema, $context, $this->uploadMapper->resolvePublicImagePath($input->imageUrl));
    }

    // Builds the edit-section form state from submitted input with the form and schema mappers.
    public function buildEditFormStateFromInput(Page $page, PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors): CmsSectionFormState
    {
        return $this->buildFormState($page, $section, $input, $errors, 'Edit Content Block ' . (int) ($section->id ?? 0), '/admin/pages/' . (int) ($page->id ?? 0) . '/update', $this->cmsPageService->getSectionTypeOptionsForPage($page));
    }

    // Collects the submitted generic section form input with the context, schema, upload, and form mappers.
    public function collectSubmittedInput(Page $page, ?PageSection $existingSection, array $request, array $files, bool $storeUploads = true): CmsSectionFormInput
    {
        $context = $this->contextMapper->resolvePageContext($page);
        $sectionType = trim((string) ($request['section_type'] ?? $existingSection?->section_type ?? ''));
        $schema = $this->schemaMapper->map($context, $sectionType);

        return $this->formMapper->mapInputFromRequest($page, $existingSection, $request, $files, $schema, $context, $this->uploadMapper, $storeUploads);
    }

    // Validates the generic section form input with the context, schema, and validation mappers.
    public function validateFormInput(Page $page, CmsSectionFormInput $input): CmsSectionFormErrors
    {
        return $this->validationMapper->validate($input, $this->schemaMapper->map($this->contextMapper->resolvePageContext($page), $input->sectionType), $this->cmsPageService->getSectionTypeOptionsForPage($page));
    }

    // Builds the stored shared page section with the schema and form mappers.
    public function buildSection(Page $page, ?PageSection $existingSection, CmsSectionFormInput $input): PageSection
    {
        return $this->formMapper->mapSection($page, $existingSection, $input, $this->schemaMapper->map($this->contextMapper->resolvePageContext($page), $input->sectionType));
    }

    // Builds one shared section form state with the context, schema, form, and upload mappers.
    private function buildFormState(Page $page, ?PageSection $section, CmsSectionFormInput $input, CmsSectionFormErrors $errors, string $heading, string $formAction, array $sectionTypeOptions): CmsSectionFormState
    {
        $context = $this->contextMapper->resolvePageContext($page);
        $selectedType = $input->sectionType !== '' ? $input->sectionType : ($section?->section_type ?? '');
        $schema = $this->schemaMapper->map($context, $selectedType);

        return $this->formMapper->mapFormState($page, $section, $input, $errors, $heading, $formAction, $sectionTypeOptions, $schema, $context, $this->uploadMapper->resolvePublicImagePath($input->imageUrl));
    }
}
