<?php

namespace App\ViewModels\Home;

use App\Models\Database\Content\PageSection;

/**
 * ViewModel for the homepage explore section.
 * Combines the left-column text block with the right-column tile grid.
 */
final class HomeExploreViewModel
{
    /**
     * @param HomeExploreTileViewModel[] $tiles
     */
    public function __construct(
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $bodyHtml,
        public readonly string $btnText,
        public readonly string $btnUrl,
        public readonly array  $tiles,
    ) {}

    /**
     * Builds the explore ViewModel from the outer section and the full sections list.
     *
     * @param PageSection[] $allSections
     */
    public static function fromSection(PageSection $section, array $allSections): self
    {
        $tileTypes = ['explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d'];
        $tiles     = [];

        foreach ($tileTypes as $type) {
            $tile = self::findFirstVisible($allSections, $type);
            if ($tile !== null) {
                $tiles[] = HomeExploreTileViewModel::fromSection($tile);
            }
        }

        return new self(
            labelText: trim((string) ($section->label_text ?? '')),
            title:     trim((string) ($section->title ?? '')),
            bodyHtml:  trim((string) ($section->content ?? '')),
            btnText:   trim((string) ($section->button_text ?? '')),
            btnUrl:    trim((string) ($section->button_url ?? '')),
            tiles:     $tiles,
        );
    }

    /**
     * @param PageSection[] $sections
     */
    private static function findFirstVisible(array $sections, string $type): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->section_type === $type && ($section->is_visible ?? true)) {
                return $section;
            }
        }
        return null;
    }
}
