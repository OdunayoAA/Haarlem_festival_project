<?php

namespace App\ViewModels\Home;

use App\Models\Database\Content\PageSection;

/**
 * ViewModel for the homepage nightlife section.
 * Aggregates the Jazz and Dance sub-section cards.
 */
final class HomeNightlifeViewModel
{
    public function __construct(
        public readonly ?HomeNightlifeCardViewModel $jazz,
        public readonly ?HomeNightlifeCardViewModel $dance,
    ) {}

    /**
     * Builds the nightlife ViewModel by locating the jazz and dance sections
     * from the full page sections list.
     *
     * @param PageSection[] $allSections
     */
    public static function fromSections(array $allSections): self
    {
        $jazzSection  = self::findFirstVisible($allSections, 'jazz_card');
        $danceSection = self::findFirstVisible($allSections, 'dance_card');

        return new self(
            jazz:  $jazzSection  !== null ? HomeNightlifeCardViewModel::fromSection($jazzSection)  : null,
            dance: $danceSection !== null ? HomeNightlifeCardViewModel::fromSection($danceSection) : null,
        );
    }

    /** Returns true when neither card has data and the section should be skipped. */
    public function isEmpty(): bool
    {
        return $this->jazz === null && $this->dance === null;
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
