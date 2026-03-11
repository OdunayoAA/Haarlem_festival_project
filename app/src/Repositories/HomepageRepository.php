<?php

namespace App\Repositories;

use App\Framework\BaseRepository;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;

final class HomepageRepository extends BaseRepository implements IHomepageRepository
{
    // Initialize homepage repository with optional page repository dependency.
    public function __construct(
        private ?IPageRepository $pageRepository = null,
    ) {
        $this->pageRepository ??= PageRepository::createDefault();
    }

    // Load the homepage page record.
    public function findHomepagePage(): ?Page
    {
        $homepagePage = $this->pageRepository->findBySlug('home');
        if (!$homepagePage) {
            return null;
        }

        return $homepagePage;
    }

    /** @return PageSection[] */
    // Load all homepage section rows for one page id.
    public function findHomepageSections(int $pageId): array
    {
        if ($pageId <= 0) {
            return [];
        }

        $sectionRows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(
            fn(array $row): PageSection => new PageSection(
                (int)($row['id'] ?? 0),
                (int)($row['page_id'] ?? $pageId),
                (string)($row['section_type'] ?? ''),
                $row['title'] ?? null,
                $row['content'] ?? null,
                $row['image_url'] ?? null,
            ),
            $sectionRows
        );
    }
}
