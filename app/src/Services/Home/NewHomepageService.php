<?php

declare(strict_types=1);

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

    public function __construct(
        private IPageRepository $pageRepo
    ) {}

    public function getPage(string $slug = 'home'): Page
    {
        $page = $this->pageRepo->findBySlug($slug);

        if (!$page) {
            throw new \RuntimeException("Page not found: $slug");
        }

        return $page;
    }

    /** @return PageSection[] */
    public function getSortedSections(int $pageId): array
    {
        return $this->getSections($pageId);
    }

    /** @return PageSection[] */
    public function getSections(int $pageId): array
    {
        return $this->pageRepo->findSectionsByPageId($pageId);
    }
}
