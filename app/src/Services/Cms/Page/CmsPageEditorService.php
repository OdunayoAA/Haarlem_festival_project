<?php

namespace App\Services\Cms\Page;

use App\Exceptions\NotFoundException;
use App\Mappers\CmsMapper\CmsEventMediaMapper;
use App\Mappers\CmsMapper\CmsEventSessionFormMapper;
use App\Mappers\CmsMapper\CmsEventSessionModelMapper;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsPageEditorState;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Cms\CmsUploadedFile;
use App\Models\FestivalPass;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Services\Cms\SectionForm\CmsSectionFormService;
use App\Services\Cms\SectionForm\ICmsSectionFormService;
use App\Services\Image\ImageService;

final class CmsPageEditorService implements ICmsPageEditorService
{
    public static function createDefault(?ICmsPageService $cmsPageService = null): self
    {
        $pageService = $cmsPageService ?? CmsPageService::createDefault();

        return new self(
            $pageService,
            CmsSectionFormService::createDefault($pageService),
            new PageRepository(),
            new CmsDetailPageDefaults(),
            new FestivalPassRepository(),
            new CmsEventMediaMapper(new ImageService()),
            new CmsEventSessionFormMapper(),
            new CmsEventSessionModelMapper(),
        );
    }

    public function __construct(
        private ICmsPageService $cmsPageService,
        private ICmsSectionFormService $cmsSectionFormService,
        private IPageRepository $pageRepository,
        private ICmsDetailPageDefaults $detailPageDefaults,
        private IFestivalPassRepository $festivalPassRepository,
        private CmsEventMediaMapper $eventMediaMapper,
        private CmsEventSessionFormMapper $festivalPassFormMapper,
        private CmsEventSessionModelMapper $festivalPassModelMapper,
    ) {}

    // Builds the clean standalone page editor state for one stored page. //
    public function getEditorState(Page $page): CmsPageEditorState
    {
        return new CmsPageEditorState(
            page: $page,
            blocks: $this->buildPageBlocks($page),
            festivalPasses: $this->festivalPasses($page),
        );
    }

    // Builds the submitted standalone page editor state for one stored page. //
    public function getSubmittedEditorState(Page $page, array $request, array $files): CmsPageEditorState
    {
        $festivalPasses = $this->submittedFestivalPasses($page, $request, $files);

        return new CmsPageEditorState(
            page: $page,
            blocks: $this->buildSubmittedPageBlocks($page, $request, $files),
            festivalPasses: $festivalPasses,
            festivalPassErrors: $this->festivalPassErrors($festivalPasses),
        );
    }

    // Syncs one submitted standalone page editor state back to storage. //
    public function updateEditorState(CmsPageEditorState $state): void
    {
        $this->syncPageBlocks($state->page, $state->blocks);
        $this->syncFestivalPasses($state->page, $state->festivalPasses);
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable content blocks for one stored page. //
    public function buildPageBlocks(Page $page): array
    {
        return $this->mapStoredBlocks($this->ensurePageSections($page));
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable content blocks for one page template definition. //
    public function buildTemplateBlocks(int $pageDefinitionId): array
    {
        return $this->mapStoredBlocks($this->templatePage($pageDefinitionId));
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds submitted page blocks with validation feedback for one stored page. //
    public function buildSubmittedPageBlocks(Page $page, array $request, array $files): array
    {
        return $this->mapSubmittedBlocks($this->ensurePageSections($page), $request, $files);
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Builds submitted template blocks with validation feedback for one page definition. //
    public function buildSubmittedTemplateBlocks(int $pageDefinitionId, array $request, array $files): array
    {
        return $this->mapSubmittedBlocks($this->templatePage($pageDefinitionId), $request, $files);
    }

    /**
     * @param CmsSectionFormState[] $blockStates
     */
    // Syncs the submitted block states back onto the stored page sections. //
    public function syncPageBlocks(Page $page, array $blockStates): void
    {
        $storedPage = $this->ensurePageSections($page);

        foreach ($blockStates as $index => $blockState) {
            $storedSection = $storedPage->sections[$index] ?? null;
            $section = $this->cmsSectionFormService->buildSection($storedPage, $storedSection, $blockState->input);

            if ($storedSection?->id !== null) {
                $this->cmsPageService->updateSection($section);
                continue;
            }

            $this->cmsPageService->createSection($section);
        }
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Maps the stored sections for one page into the reusable content block states. //
    private function mapStoredBlocks(Page $page): array
    {
        return array_map(
            fn(PageSection $section): CmsSectionFormState => $this->cmsSectionFormService->buildEditFormState($page, $section),
            $page->sections,
        );
    }

    /**
     * @return CmsSectionFormState[]
     */
    // Maps the submitted page payload into reusable content block states with validation messages. //
    private function mapSubmittedBlocks(Page $page, array $request, array $files): array
    {
        $blockStates = [];

        foreach ($page->sections as $index => $section) {
            $blockRequest = $this->blockRequest($request, $index);
            $blockFiles = $this->blockFiles($files, $index);
            $input = $this->cmsSectionFormService->collectSubmittedInput($page, $section, $blockRequest, $blockFiles);
            $errors = $this->cmsSectionFormService->validateFormInput($page, $input);
            $blockStates[] = $this->cmsSectionFormService->buildEditFormStateFromInput($page, $section, $input, $errors);
        }

        return $blockStates;
    }

    // Ensures the selected page has its template sections before the page editor starts rendering. //
    private function ensurePageSections(Page $page): Page
    {
        $storedPage = $page->id !== null ? $this->cmsPageService->getPageById($page->id) : null;

        if ($storedPage === null) {
            throw new NotFoundException('The selected page could not be found.');
        }

        $defaultSections = $this->defaultSections($storedPage);

        if ($defaultSections === []) {
            return $storedPage;
        }

        $this->removeUnexpectedTemplateSections($storedPage, $defaultSections);
        $this->syncMissingTemplateSections($storedPage, $defaultSections);

        return $this->cmsPageService->getPageById((int) $storedPage->id) ?? $storedPage;
    }

    // Loads the template page used by one create flow from code-owned defaults or the legacy source. //
    private function templatePage(int $pageDefinitionId): Page
    {
        $pageDefinitionCode = $this->requirePageDefinitionCode($pageDefinitionId);
        $defaultSections = $this->detailPageDefaults->build($pageDefinitionCode);

        if ($defaultSections !== []) {
            return new Page(
                id: null,
                page_definition_id: $pageDefinitionId,
                page_definition_code: $pageDefinitionCode,
                sections: $defaultSections,
            );
        }

        return $this->blankTemplatePage($this->requireTemplatePage($pageDefinitionId));
    }

    /**
     * @return PageSection[]
     */
    // Loads the code-owned default sections for the selected stored page. //
    private function defaultSections(Page $page): array
    {
        return $this->detailPageDefaults->build($page->pageDefinitionCode, (int) ($page->id ?? 0));
    }

    // Loads the first real page for the selected definition and ensures it has editable sections. //
    private function requireTemplatePage(int $pageDefinitionId): Page
    {
        $templatePage = $this->pageRepository->findTemplatePageByDefinitionId($pageDefinitionId);

        if ($templatePage?->id === null) {
            throw new NotFoundException('The selected page template could not be found.');
        }

        return $this->ensurePageSections($templatePage);
    }

    // Loads the required page-definition code used by the shared detail defaults. //
    private function requirePageDefinitionCode(int $pageDefinitionId): string
    {
        $pageDefinitionCode = $this->pageRepository->findPageDefinitionCodeById($pageDefinitionId);

        if ($pageDefinitionCode !== null && $pageDefinitionCode !== '') {
            return $pageDefinitionCode;
        }

        throw new NotFoundException('The selected page template could not be found.');
    }

    // Blanks event-specific content from the live template page while keeping the structure and shared labels. //
    private function blankTemplatePage(Page $page): Page
    {
        $page->sections = array_map(
            fn(PageSection $section): PageSection => new PageSection(
                id: null,
                page_id: 0,
                section_type: $section->section_type,
                title: $section->title,
                content: null,
                image_url: null,
                sort_order: $section->sort_order,
                is_visible: $section->is_visible,
                button_text: $section->button_text,
                button_url: $section->button_url,
                subtitle: $section->subtitle,
                label_text: $section->label_text,
                data: [],
            ),
            $page->sections,
        );

        return $page;
    }

    // Clones one template section onto the selected page without carrying over the original id. //
    private function cloneSection(Page $page, PageSection $section): PageSection
    {
        return new PageSection(
            id: null,
            page_id: (int) ($page->id ?? 0),
            section_type: $section->section_type,
            title: $section->title,
            content: $section->content,
            image_url: $section->image_url,
            sort_order: $section->sort_order,
            is_visible: $section->is_visible,
            button_text: $section->button_text,
            button_url: $section->button_url,
            subtitle: $section->subtitle,
            label_text: $section->label_text,
            data: $section->data,
        );
    }

    /**
     * @param PageSection[] $templateSections
     */
    // Syncs any template blocks that are still missing from the stored page. //
    private function syncMissingTemplateSections(Page $page, array $templateSections): void
    {
        $existingTypeCounts = [];

        foreach ($page->sections as $existingSection) {
            $existingType = trim((string) $existingSection->sectionType);
            $existingTypeCounts[$existingType] = ($existingTypeCounts[$existingType] ?? 0) + 1;
        }

        foreach ($templateSections as $templateSection) {
            $templateType = trim((string) $templateSection->sectionType);
            $requiredCount = $this->countTemplateType($templateSections, $templateType);

            if (($existingTypeCounts[$templateType] ?? 0) >= $requiredCount) {
                continue;
            }

            $this->cmsPageService->createSection($this->cloneSection($page, $templateSection));
            $existingTypeCounts[$templateType] = ($existingTypeCounts[$templateType] ?? 0) + 1;
        }
    }

    /**
     * @param PageSection[] $templateSections
     */
    // Deletes extra stored template sections that do not belong to the fixed page structure. //
    private function removeUnexpectedTemplateSections(Page $page, array $templateSections): void
    {
        $allowedCounts = $this->templateTypeCounts($templateSections);
        $seenCounts = [];

        foreach ($page->sections as $section) {
            $sectionType = trim((string) $section->sectionType);
            $seenCounts[$sectionType] = ($seenCounts[$sectionType] ?? 0) + 1;

            if (!$this->shouldKeepTemplateSection($section, $allowedCounts, $seenCounts)) {
                $this->cmsPageService->deleteSection((int) $section->id);
            }
        }
    }

    /**
     * @param array<string, int> $allowedCounts
     * @param array<string, int> $seenCounts
     */
    // Tells the page repair flow whether one stored section still belongs to the fixed template. //
    private function shouldKeepTemplateSection(PageSection $section, array $allowedCounts, array $seenCounts): bool
    {
        $sectionType = trim((string) $section->sectionType);
        $allowedCount = $allowedCounts[$sectionType] ?? 0;

        return $allowedCount > 0 && ($seenCounts[$sectionType] ?? 0) <= $allowedCount;
    }

    /**
     * @param PageSection[] $templateSections
     * @return array<string, int>
     */
    // Builds the section-type counts used by the fixed detail-page repair flow. //
    private function templateTypeCounts(array $templateSections): array
    {
        $counts = [];

        foreach ($templateSections as $templateSection) {
            $sectionType = trim((string) $templateSection->sectionType);
            $counts[$sectionType] = ($counts[$sectionType] ?? 0) + 1;
        }

        return $counts;
    }

    /**
     * @param PageSection[] $templateSections
     */
    // Counts how many times the selected section type appears in the template block set. //
    private function countTemplateType(array $templateSections, string $sectionType): int
    {
        $count = 0;

        foreach ($templateSections as $templateSection) {
            if ($templateSection->sectionType === $sectionType) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @return CmsEventPassFormInput[]
     */
    // Loads the shared festival-pass rows owned by the selected landing page. //
    private function festivalPasses(Page $page): array
    {
        if (!$this->supportsFestivalPasses($page)) {
            return [];
        }

        return array_map(
            fn(FestivalPass $festivalPass): CmsEventPassFormInput => $this->festivalPassFormMapper->mapFestivalPass($festivalPass),
            $this->festivalPassRepository->findByEventTypeId($this->eventTypeId($page)),
        );
    }

    /**
     * @return CmsEventPassFormInput[]
     */
    // Builds the submitted shared festival-pass rows for one landing-page save. //
    private function submittedFestivalPasses(Page $page, array $request, array $files): array
    {
        if (!$this->supportsFestivalPasses($page)) {
            return [];
        }

        return $this->requestedFestivalPasses($request['festival_passes'] ?? [], $files['festival_passes'] ?? null);
    }

    /**
     * @param CmsEventPassFormInput[] $festivalPasses
     * @return array<string, string>
     */
    // Validates the submitted landing-page festival-pass rows. //
    private function festivalPassErrors(array $festivalPasses): array
    {
        $errors = [];

        foreach ($festivalPasses as $index => $festivalPass) {
            if ($festivalPass->isEmpty()) {
                continue;
            }

            $prefix = (string) $index;
            $imageError = $this->eventMediaMapper->validateImageUpload($festivalPass->imageUpload, 'festival pass image');

            if ($festivalPass->title === '') {
                $errors[$prefix . '.title'] = 'Please enter the pass title.';
            }

            if (!$this->isValidPassPrice($festivalPass->price)) {
                $errors[$prefix . '.price'] = 'Please enter a valid pass price.';
            }

            if ($imageError !== '') {
                $errors[$prefix . '.image_upload'] = $imageError;
            }

            if ($festivalPass->sortOrder !== '' && !$this->isIntegerString($festivalPass->sortOrder)) {
                $errors[$prefix . '.sort_order'] = 'Sort order must be a whole number.';
            }
        }

        return $errors;
    }

    /**
     * @param CmsEventPassFormInput[] $requestedPasses
     */
    // Syncs the submitted landing-page festival passes onto the shared event-type records. //
    private function syncFestivalPasses(Page $page, array $requestedPasses): void
    {
        if (!$this->supportsFestivalPasses($page)) {
            return;
        }

        $existingPasses = $this->festivalPasses($page);
        $resolvedPasses = $this->eventMediaMapper->resolvePassInputs($requestedPasses, $existingPasses);
        $existingPassesById = $this->festivalPassesById($page);
        $filteredPasses = $this->filledFestivalPasses($resolvedPasses);
        $requestedIds = $this->festivalPassIds($filteredPasses);

        foreach ($existingPassesById as $existingPassId => $existingPass) {
            if (!in_array($existingPassId, $requestedIds, true)) {
                $this->festivalPassRepository->delete($existingPassId);
            }
        }

        foreach ($filteredPasses as $festivalPass) {
            $existingPass = $festivalPass->id !== null ? ($existingPassesById[$festivalPass->id] ?? null) : null;
            $festivalPassModel = $this->festivalPassModelMapper->mapFestivalPass($festivalPass, $this->eventTypeId($page), $existingPass);

            if ($existingPass !== null) {
                $this->festivalPassRepository->update($festivalPassModel);
                continue;
            }

            $this->festivalPassRepository->create($festivalPassModel);
        }
    }

    /**
     * @param mixed $passes
     * @return CmsEventPassFormInput[]
     */
    // Parses the posted landing-page festival-pass rows into typed CMS input models. //
    private function requestedFestivalPasses(mixed $passes, mixed $uploads): array
    {
        if (!is_array($passes)) {
            return [];
        }

        $items = [];

        foreach ($passes as $passIndex => $passRequest) {
            if (!is_array($passRequest)) {
                continue;
            }

            $items[] = CmsEventPassFormInput::fromRequest($passRequest, $this->passUpload($uploads, (string) $passIndex));
        }

        return $items;
    }

    /**
     * @return array<int, FestivalPass>
     */
    // Loads the stored shared festival passes keyed by id for one landing page. //
    private function festivalPassesById(Page $page): array
    {
        $festivalPasses = [];

        foreach ($this->festivalPassRepository->findByEventTypeId($this->eventTypeId($page)) as $festivalPass) {
            $festivalPasses[$festivalPass->id] = $festivalPass;
        }

        return $festivalPasses;
    }

    /**
     * @param CmsEventPassFormInput[] $festivalPasses
     * @return CmsEventPassFormInput[]
     */
    // Removes empty shared festival-pass rows before they reach storage. //
    private function filledFestivalPasses(array $festivalPasses): array
    {
        return array_values(array_filter(
            $festivalPasses,
            static fn(CmsEventPassFormInput $festivalPass): bool => !$festivalPass->isEmpty(),
        ));
    }

    /**
     * @param CmsEventPassFormInput[] $festivalPasses
     * @return int[]
     */
    // Loads the submitted shared festival-pass ids used by the delete-sync flow. //
    private function festivalPassIds(array $festivalPasses): array
    {
        return array_values(array_filter(
            array_map(static fn(CmsEventPassFormInput $festivalPass): ?int => $festivalPass->id, $festivalPasses),
            static fn(?int $id): bool => $id !== null,
        ));
    }

    // Tells the page editor whether the selected page owns shared festival-pass records. //
    private function supportsFestivalPasses(Page $page): bool
    {
        return in_array($page->pageDefinitionCode, ['landing-dance', 'landing-jazz'], true) && $page->eventTypeId !== null;
    }

    // Loads the required event-type id for the shared landing-page festival-pass editor. //
    private function eventTypeId(Page $page): int
    {
        return (int) ($page->eventTypeId ?? 0);
    }

    // Validates the submitted landing-page festival-pass price. //
    private function isValidPassPrice(string $value): bool
    {
        return preg_match('/^\d+(\.\d{1,2})?$/', $value) === 1 && (float) $value >= 0;
    }

    // Validates the submitted landing-page festival-pass sort order. //
    private function isIntegerString(string $value): bool
    {
        return preg_match('/^-?\d+$/', $value) === 1;
    }

    // Extracts one uploaded festival-pass image from the nested landing-page payload. //
    private function passUpload(mixed $uploads, string $index): CmsUploadedFile
    {
        if (!is_array($uploads)) {
            return new CmsUploadedFile();
        }

        return CmsUploadedFile::fromArray([
            'name' => $uploads['name'][$index]['image_upload'] ?? '',
            'type' => $uploads['type'][$index]['image_upload'] ?? '',
            'tmp_name' => $uploads['tmp_name'][$index]['image_upload'] ?? '',
            'error' => $uploads['error'][$index]['image_upload'] ?? UPLOAD_ERR_NO_FILE,
            'size' => $uploads['size'][$index]['image_upload'] ?? 0,
        ]);
    }

    // Extracts one submitted block request from the nested page editor payload. //
    private function blockRequest(array $request, int $index): array
    {
        return is_array($request['blocks'][$index] ?? null) ? $request['blocks'][$index] : [];
    }

    // Extracts the uploaded files that belong to one nested page editor block. //
    private function blockFiles(array $files, int $index): array
    {
        $blockFiles = $files['blocks'] ?? null;

        if (!is_array($blockFiles)) {
            return [];
        }

        return array_filter([
            'image_file' => $this->singleBlockUpload($blockFiles, $index, 'image_file'),
            'structured_images' => $this->groupedBlockUploads($blockFiles, $index, 'structured_images'),
        ]);
    }

    // Extracts one uploaded file from the nested page block payload. //
    private function singleBlockUpload(array $blockFiles, int $index, string $key): array
    {
        if (!isset($blockFiles['name'][$index][$key])) {
            return [];
        }

        return [
            'name' => $blockFiles['name'][$index][$key] ?? '',
            'type' => $blockFiles['type'][$index][$key] ?? '',
            'tmp_name' => $blockFiles['tmp_name'][$index][$key] ?? '',
            'error' => $blockFiles['error'][$index][$key] ?? UPLOAD_ERR_NO_FILE,
            'size' => $blockFiles['size'][$index][$key] ?? 0,
        ];
    }

    // Extracts the grouped structured-image uploads from one nested page block payload. //
    private function groupedBlockUploads(array $blockFiles, int $index, string $key): array
    {
        if (!is_array($blockFiles['name'][$index][$key] ?? null)) {
            return [];
        }

        return [
            'name' => $blockFiles['name'][$index][$key],
            'type' => $blockFiles['type'][$index][$key] ?? [],
            'tmp_name' => $blockFiles['tmp_name'][$index][$key] ?? [],
            'error' => $blockFiles['error'][$index][$key] ?? [],
            'size' => $blockFiles['size'][$index][$key] ?? [],
        ];
    }
}
