<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel for a single nightlife card (Jazz or Dance).
 */
final class HomeNightlifeCardViewModel
{
    public function __construct(
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $imagePath,
        public readonly string $content,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    /**
     * Builds a nightlife card ViewModel from one CMS section.
     */
    public static function fromSection(PageSection $section): self
    {
        return new self(
            labelText: trim((string) ($section->label_text ?? '')),
            title:     trim((string) ($section->title ?? '')),
            imagePath: (new CmsSectionUploadMapper())->resolvePublicImagePath((string) ($section->image_url ?? '')),
            content:   trim((string) ($section->content ?? '')),
            btnText:   trim((string) ($section->button_text ?? '')),
            btnUrl:    trim((string) ($section->button_url ?? '')),
        );
    }
}
