<?php

namespace App\Services\Cms;

use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use RuntimeException;
use Throwable;

final class CmsPageService implements ICmsPageService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
    ) {
        $this->pageRepository = $this->pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $this->pageSectionRepository ?? new PageSectionRepository();
    }

    public function getPages(): array
    {
        try {
            $pages = $this->pageRepository->findAll();
            $pageIds = array_values(array_filter(
                array_map(static fn(Page $page): ?int => $page->id, $pages),
                static fn(?int $id): bool => $id !== null
            ));

            $sectionsByPageId = $this->pageSectionRepository->findByPageIdsGrouped($pageIds);

            foreach ($pages as $page) {
                $page->sections = $page->id !== null
                    ? ($sectionsByPageId[$page->id] ?? [])
                    : [];
            }

            return $pages;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS pages.', 0, $throwable);
        }
    }

    public function getPageById(int $id): ?Page
    {
        try {
            $page = $this->pageRepository->findById($id);

            if ($page !== null && $page->id !== null) {
                $page->sections = $this->pageSectionRepository->findByPageId($page->id);
            }

            return $page;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load CMS page.', 0, $throwable);
        }
    }

    public function getSectionsForPage(int $pageId): array
    {
        try {
            return $this->pageSectionRepository->findByPageId($pageId);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load page sections.', 0, $throwable);
        }
    }

    public function getSectionById(int $id): ?PageSection
    {
        try {
            return $this->pageSectionRepository->findById($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load page section.', 0, $throwable);
        }
    }

    public function createSection(PageSection $section): int
    {
        try {
            return $this->pageSectionRepository->create($section);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to create page section.', 0, $throwable);
        }
    }

    public function updateSection(PageSection $section): bool
    {
        try {
            return $this->pageSectionRepository->update($section);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to update page section.', 0, $throwable);
        }
    }

    public function deleteSection(int $id): bool
    {
        try {
            return $this->pageSectionRepository->delete($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to delete page section.', 0, $throwable);
        }
    }

    public function createPage(Page $page): int
    {
        try {
            return $this->pageRepository->create($page);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to create page.', 0, $throwable);
        }
    }

    public function updatePage(Page $page): bool
    {
        try {
            return $this->pageRepository->update($page);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to update page.', 0, $throwable);
        }
    }

    public function deletePage(int $id): bool
    {
        try {
            return $this->pageRepository->delete($id);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to delete page.', 0, $throwable);
        }
    }
}
