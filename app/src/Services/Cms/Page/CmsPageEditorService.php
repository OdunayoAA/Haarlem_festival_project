<?php

namespace App\Services\Cms\Page;

use App\Exceptions\NotFoundException;
use App\Models\Cms\CmsPageEditorState;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Services\Cms\SectionForm\CmsSectionFormService;
use App\Services\Cms\SectionForm\ICmsSectionFormService;

final class CmsPageEditorService implements ICmsPageEditorService
{
    public static function createDefault(?ICmsPageService $cmsPageService = null): self
    {
        $pageService = $cmsPageService ?? CmsPageService::createDefault();

        return new self(
            $pageService,
            CmsSectionFormService::createDefault($pageService),
            new PageRepository(),
        );
    }

    public function __construct(
        private ICmsPageService $cmsPageService,
        private ICmsSectionFormService $cmsSectionFormService,
        private IPageRepository $pageRepository,
    ) {}

    // Builds the clean standalone page editor state for one stored page. //
    public function getEditorState(Page $page): CmsPageEditorState
    {
        return new CmsPageEditorState($page, $this->buildPageBlocks($page));
    }

    // Builds the submitted standalone page editor state for one stored page. //
    public function getSubmittedEditorState(Page $page, array $request, array $files): CmsPageEditorState
    {
        return new CmsPageEditorState($page, $this->buildSubmittedPageBlocks($page, $request, $files));
    }

    // Syncs one submitted standalone page editor state back to storage. //
    public function updateEditorState(CmsPageEditorState $state): void
    {
        $this->syncPageBlocks($state->page, $state->blocks);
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
        return $this->mapStoredBlocks($this->blankTemplatePage($this->requireTemplatePage($pageDefinitionId)));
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
        return $this->mapSubmittedBlocks($this->blankTemplatePage($this->requireTemplatePage($pageDefinitionId)), $request, $files);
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

        $templatePage = $storedPage->pageDefinitionId !== null
            ? $this->pageRepository->findTemplatePageByDefinitionId($storedPage->pageDefinitionId)
            : null;

        if ($storedPage->sections !== [] && ($templatePage?->id === null || $templatePage->id === $storedPage->id)) {
            return $storedPage;
        }

        if ($templatePage?->id === null || $templatePage->id === $storedPage->id) {
            return $storedPage;
        }

        $this->syncMissingTemplateSections($storedPage, $this->cmsPageService->getSectionsForPage($templatePage->id));

        return $this->cmsPageService->getPageById((int) $storedPage->id) ?? $storedPage;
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
        $existingSections = $page->sections;
        $existingTypeCounts = [];

        foreach ($existingSections as $existingSection) {
            $existingType = trim((string) $existingSection->sectionType);
            $existingTypeCounts[$existingType] = ($existingTypeCounts[$existingType] ?? 0) + 1;
        }

        foreach ($templateSections as $templateSection) {
            $templateType = trim((string) $templateSection->sectionType);
            $templateCount = ($existingTypeCounts[$templateType] ?? 0) + 1;
            $requiredCount = $this->countTemplateType($templateSections, $templateType);

            if ($templateCount > $requiredCount) {
                continue;
            }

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
