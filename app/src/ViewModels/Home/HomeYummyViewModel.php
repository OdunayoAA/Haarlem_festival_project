<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel for the homepage Yummy (food) section.
 */
final class HomeYummyViewModel
{
    public function __construct(
        public readonly string $imagePath,
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $bodyHtml,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    /**
     * Builds the Yummy ViewModel from one CMS page section.
     */
    public static function fromSection(PageSection $section): self
    {
        return new self(
            imagePath: (new CmsSectionUploadMapper())->resolvePublicImagePath((string) ($section->image_url ?? '')),
            labelText: trim((string) ($section->label_text ?? '')),
            title:     trim((string) ($section->title ?? '')),
            subtitle:  trim((string) ($section->subtitle ?? '')),
            bodyHtml:  trim((string) ($section->content ?? '')),
            btnText:   trim((string) ($section->button_text ?? '')),
            btnUrl:    trim((string) ($section->button_url ?? '')),
        );
    }
}
