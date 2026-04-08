<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel for a single tile within the homepage explore grid.
 */
final class HomeExploreTileViewModel
{
    public function __construct(
        public readonly string $imagePath,
        public readonly string $title,
        public readonly string $content,
        public readonly bool   $isPlain,
    ) {}

    /**
     * Builds a tile ViewModel from one CMS explore-tile section.
     */
    public static function fromSection(PageSection $section): self
    {
        $imagePath = (new CmsSectionUploadMapper())->resolvePublicImagePath((string) ($section->image_url ?? ''));

        return new self(
            imagePath: $imagePath,
            title:     trim((string) ($section->title ?? '')),
            content:   trim((string) ($section->content ?? '')),
            isPlain:   $imagePath === '',
        );
    }
}
