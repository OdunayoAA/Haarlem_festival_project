<?php

namespace App\ViewModels\Home;

use App\Models\PageSection;
use App\Services\Cms\SectionForm\CmsSectionUploadMapper;

/**
 * ViewModel shared by the History card and Stories card homepage sections.
 * Both sections follow the same image-left/right + copy layout.
 */
final class HomeSplitCardViewModel
{
    public function __construct(
        public readonly string $imagePath,
        public readonly string $imageCaption,
        public readonly string $labelText,
        public readonly string $title,
        public readonly string $bodyHtml,
        public readonly string $btnText,
        public readonly string $btnUrl,
    ) {}

    /**
     * Builds the split-card ViewModel from one CMS page section.
     */
    public static function fromSection(PageSection $section): self
    {
        return new self(
            imagePath:    (new CmsSectionUploadMapper())->resolvePublicImagePath((string) ($section->image_url ?? '')),
            imageCaption: trim((string) ($section->subtitle ?? '')),
            labelText:    trim((string) ($section->label_text ?? '')),
            title:        trim((string) ($section->title ?? '')),
            bodyHtml:     trim((string) ($section->content ?? '')),
            btnText:      trim((string) ($section->button_text ?? '')),
            btnUrl:       trim((string) ($section->button_url ?? '')),
        );
    }
}
