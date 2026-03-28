<?php

namespace App\Services\Cms\Page;

use App\Models\Cms\CmsPageEditorState;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;

interface ICmsPageEditorService
{
    // Builds the clean standalone page editor state for one stored page.
    public function getEditorState(Page $page): CmsPageEditorState;

    // Builds the submitted standalone page editor state for one stored page.
    public function getSubmittedEditorState(Page $page, array $request, array $files): CmsPageEditorState;

    // Syncs one submitted standalone page editor state back to storage.
    public function updateEditorState(CmsPageEditorState $state): void;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable content blocks for one stored page.
    public function buildPageBlocks(Page $page): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds the editable content blocks for one page template definition.
    public function buildTemplateBlocks(int $pageDefinitionId): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds submitted page blocks with validation feedback for one stored page.
    public function buildSubmittedPageBlocks(Page $page, array $request, array $files): array;

    /**
     * @return CmsSectionFormState[]
     */
    // Builds submitted template blocks with validation feedback for one page definition.
    public function buildSubmittedTemplateBlocks(int $pageDefinitionId, array $request, array $files): array;

    /**
     * @param CmsSectionFormState[] $blockStates
     */
    // Syncs the submitted block states back onto the stored page sections.
    public function syncPageBlocks(Page $page, array $blockStates): void;
}