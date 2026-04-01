<?php

namespace App\Services\Homepage;

use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use Exception;
use RuntimeException;
use Throwable;

final class HomepageService implements IHomepageService
{
    public function __construct(
        private ?IPageRepository $pageRepository = null,
        private ?IPageSectionRepository $pageSectionRepository = null,
    ) {
        $this->pageRepository = $pageRepository ?? new PageRepository();
        $this->pageSectionRepository = $pageSectionRepository ?? new PageSectionRepository();
    }

    public function getPage(): ?Page
    {
        try {
            return $this->pageRepository->findBySlug('home');
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load homepage.', 0, $throwable);
        }
    }

    /**
     * @return PageSection[]
     */
    public function getSections(): array
    {
        try {
            $page = $this->getPage();

            if ($page === null || $page->id === null) {
                throw new Exception('Homepage not found.');
            }

            return $this->pageSectionRepository->findByPageId($page->id);
        } catch (Exception $exception) {
            throw $exception;
        } catch (Throwable $throwable) {
            throw new RuntimeException('Failed to load homepage sections.', 0, $throwable);
        }
    }
}
