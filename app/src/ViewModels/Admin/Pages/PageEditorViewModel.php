<?php

namespace App\ViewModels\Admin\Pages;

use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsPageEditorState;
use App\Models\Cms\CmsSectionFormState;
use App\Models\Page;
use App\ViewModels\Admin\Events\EventPassViewModel;

final class PageEditorViewModel
{
    /**
     * @param PageSectionBlockViewModel[] $blocks
     * @param EventPassViewModel[] $festivalPasses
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
        public readonly bool $showFestivalPassEditor,
        public readonly string $festivalPassNotice,
        public readonly array $festivalPasses,
        public readonly EventPassViewModel $emptyFestivalPass,
        public readonly string $pageTitle = 'Edit Page - Haarlem Festival CMS',
        public readonly string $css = '/css/admin/cms-text-editor.css',
    ) {}

    // Builds the aggregated page editor from one typed page editor state. //
    public static function fromFormState(CmsPageEditorState $state): self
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
            showFestivalPassEditor: $state->showsFestivalPassEditor(),
            festivalPassNotice: self::festivalPassNotice($state),
            festivalPasses: self::buildFestivalPasses($state),
            emptyFestivalPass: self::emptyFestivalPass(),
        );
    }

    /**
     * @param CmsSectionFormState[] $blockStates
     * @return PageSectionBlockViewModel[]
     */
    // Builds the render-ready content block cards for the aggregated page editor. //
    private static function buildBlocks(array $blockStates): array
    {
        return PageSectionBlockViewModel::fromBlockStates($blockStates);
    }

    /**
     * @return EventPassViewModel[]
     */
    // Builds the shared landing-page festival-pass cards for the aggregated page editor. //
    private static function buildFestivalPasses(CmsPageEditorState $state): array
    {
        $festivalPasses = $state->festivalPasses;

        if ($festivalPasses === [] && $state->showsFestivalPassEditor()) {
            $festivalPasses[] = CmsEventPassFormInput::empty();
        }

        $items = [];

        foreach ($festivalPasses as $index => $festivalPass) {
            $items[] = new EventPassViewModel(
                id: $festivalPass->id !== null ? (string) $festivalPass->id : '',
                title: $festivalPass->title,
                subtitle: $festivalPass->subtitle,
                description: $festivalPass->description,
                price: $festivalPass->price,
                badgeText: $festivalPass->badgeText,
                disclaimer: $festivalPass->disclaimer,
                imageUrl: $festivalPass->imageUrl,
                imagePreviewUrl: self::previewUrl($festivalPass->imageUrl),
                buttonText: $festivalPass->buttonText,
                sortOrder: $festivalPass->sortOrder,
                titleError: trim((string) ($state->festivalPassErrors[$index . '.title'] ?? '')),
                priceError: trim((string) ($state->festivalPassErrors[$index . '.price'] ?? '')),
                imageError: trim((string) ($state->festivalPassErrors[$index . '.image_upload'] ?? '')),
                sortOrderError: trim((string) ($state->festivalPassErrors[$index . '.sort_order'] ?? '')),
            );
        }

        return $items;
    }

    // Builds the empty festival-pass card template used by the landing-page editor. //
    private static function emptyFestivalPass(): EventPassViewModel
    {
        return new EventPassViewModel(
            id: '',
            title: '',
            subtitle: '',
            description: '',
            price: '',
            badgeText: '',
            disclaimer: '',
            imageUrl: '',
            imagePreviewUrl: '',
            buttonText: '',
            sortOrder: '0',
            titleError: '',
            priceError: '',
            imageError: '',
            sortOrderError: '',
        );
    }

    // Resolves the edit notice shown above the landing-page festival-pass editor. //
    private static function festivalPassNotice(CmsPageEditorState $state): string
    {
        return match ($state->page->pageDefinitionCode) {
            'landing-dance' => 'These pass cards are shared across the Dance landing page and Dance order flow.',
            'landing-jazz' => 'These pass cards are shared across the Jazz landing page and Jazz order flow.',
            default => '',
        };
    }

    // Resolves the preview path for one stored landing-page festival-pass image. //
    private static function previewUrl(string $storedValue): string
    {
        $value = trim($storedValue);

        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, '/') || str_starts_with($value, 'http://') || str_starts_with($value, 'https://') || str_starts_with($value, '//')) {
            return $value;
        }

        return '/uploads/' . ltrim($value, '/');
    }

    // Builds the page heading shown above the aggregated page editor. //
    private static function pageHeading(Page $page): string
    {
        return 'Edit ' . self::pageKindLabel($page);
    }

    // Builds the CMS page-kind label used by the page editor header. //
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
