<?php

namespace App\ViewModels\Admin\Pages;

use App\Models\Cms\CmsPageEditorState;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;

final class PageEditorViewModel
{
    /**
     * @param PageSectionBlockViewModel[] $blocks
     */
    public function __construct(
        public readonly int $id,
        public readonly string $heading,
        public readonly string $formAction,
        public readonly string $title,
        public readonly string $slug,
        public readonly string $pageKindLabel,
        public readonly string $backUrl,
        public readonly string $backLabel,
        public readonly string $formError,
        public readonly array $blocks,
        public readonly string $pageTitle = 'Edit Page - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-text-editor.css',
    ) {}

    // Builds the aggregated page editor from one typed page editor state.
    public static function fromEditorState(CmsPageEditorState $state): self
    {
        return new self(
            id: (int) ($state->page->id ?? 0),
            heading: self::pageHeading($state->page),
            formAction: '/admin/pages/' . (int) ($state->page->id ?? 0) . '/update',
            title: trim((string) ($state->page->title ?? '')),
            slug: trim((string) ($state->page->slug ?? '')),
            pageKindLabel: self::pageKindLabel($state->page),
            backUrl: '/admin/pages',
            backLabel: 'Back to Pages',
            formError: $state->formError,
            blocks: self::buildBlocks($state->blocks),
        );
    }

    /**
     * @param CmsSectionFormState[] $blockStates
     * @return PageSectionBlockViewModel[]
     */
    // Builds the render-ready content block cards for the aggregated page editor.
    private static function buildBlocks(array $blockStates): array
    {
        return PageSectionBlockViewModel::fromBlockStates($blockStates);
    }

    // Builds the page heading shown above the aggregated page editor.
    private static function pageHeading(Page $page): string
    {
        return 'Edit ' . self::pageKindLabel($page);
    }

    // Builds the CMS page-kind label used by the page editor header.
    private static function pageKindLabel(Page $page): string
    {
        if ($page->pageDefinitionCode === 'fixed-home') {
            return 'Homepage';
        }

        if ($page->eventType !== '') {
            return $page->eventType . ' Landing Page';
        }

        return 'Page';
    }
}