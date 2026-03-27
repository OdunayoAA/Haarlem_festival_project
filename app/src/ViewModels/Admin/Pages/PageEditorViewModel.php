<?php

namespace App\ViewModels\Admin\Pages;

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

    /**
     * @param CmsSectionFormState[] $blockStates
     */
    // Builds the aggregated page editor from the stored page and block states.
    public static function fromPage(Page $page, array $blockStates, string $formError = ''): self
    {
        return new self(
            id: (int) ($page->id ?? 0),
            heading: self::pageHeading($page),
            formAction: '/admin/pages/' . (int) ($page->id ?? 0) . '/update',
            title: trim((string) ($page->title ?? '')),
            slug: trim((string) ($page->slug ?? '')),
            pageKindLabel: self::pageKindLabel($page),
            backUrl: '/admin/pages',
            backLabel: 'Back to Pages',
            formError: $formError,
            blocks: self::buildBlocks($blockStates),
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
