<?php

namespace App\Services\Home;

use App\Enums\SectionType;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;

final class NewHomepageService implements INewHomepageService
{
    public static function createDefault(): self
    {
        return new self(PageRepository::createDefault());
    }

    public function __construct(private IPageRepository $pageRepo) {}

    public function getPage(string $slug = 'home'): Page
    {
        $page = $this->pageRepo->findBySlug($slug);
        if (!$page || !$page->id) {
            throw new \RuntimeException('Page not found: ' . $slug);
        }
        return $page;
    }

    /** @return PageSection[] in DB order */
    public function getSortedSections(int $pageId): array
    {
        $sections = $this->pageRepo->findSectionsByPageId($pageId);

        // Custom ordering for homepage sections
        $order = [
            SectionType::HeroBanner->value,
            SectionType::AboutSection->value,
            SectionType::Explore->value,
            SectionType::JazzCard->value,
            SectionType::DanceCard->value,
            SectionType::StoriesCard->value,
            SectionType::HistoryCard->value,
            SectionType::YummyCard->value,
        ];
        $pos = array_flip($order);

        usort($sections, function (PageSection $a, PageSection $b) use ($pos) {
            $pa = $pos[$a->section_type] ?? 999;
            $pb = $pos[$b->section_type] ?? 999;
            return $pa <=> $pb;
        });

        // Attach per-section data using a match on section_type; skip unknown types gracefully
        foreach ($sections as $section) {
            $sectionType = SectionType::tryFrom($section->section_type);
            if ($sectionType === null) {
                $section->data = [];
                continue;
            }
            $section->data = $this->buildSectionData($sectionType, $section);
        }

        return $sections;
    }

    private function buildSectionData(SectionType $sectionType, PageSection $section): array
    {
        return match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::AboutSection,
            // SectionType::Explore,
            SectionType::JazzCard,
            SectionType::DanceCard,
            SectionType::StoriesCard,
            SectionType::HistoryCard,
            SectionType::YummyCard,
            SectionType::EventCard => [],

            default => [],
        };
    }

}
