<?php

namespace App\Services\Public\Homepage;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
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

    // Get: loads the homepage record from the database. //
    public function getPage(): ?Page
    {
        try {
            return $this->pageRepository->findPageBySlug('home');
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load homepage.', 0, $throwable);
        }
    }

    // Get: loads the homepage sections from the database. //
    public function getSections(): array
    {
        try {
            $page = $this->getPage();

            if ($page === null || $page->id === null) {
                throw new NotFoundException('Homepage not found.');
            }

            return $this->pageSectionRepository->findPageSectionsByPageId($page->id);
        } catch (NotFoundException $exception) {
            throw $exception;
        } catch (Throwable $throwable) {
            throw new ConflictException('Failed to load homepage sections.', 0, $throwable);
        }
    }
}

