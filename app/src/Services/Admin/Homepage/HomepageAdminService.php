<?php

namespace App\Services\Admin\Homepage;

use App\Exceptions\NotFoundException;
use App\Mappers\Homepage\HomepageLandingRequestMapper;
use App\Mappers\Homepage\HomepageLandingSectionMapper;
use App\Models\Admin\Homepage\HomepageLandingPageState;
use App\Models\Database\Content\Page;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminUploadStorage;

final class HomepageAdminService implements IHomepageAdminService
{
    private const PAGE_CODE = 'fixed-home';

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new HomepageLandingSectionMapper(),
            new HomepageLandingRequestMapper($uploads),
            $uploads,
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private HomepageLandingSectionMapper $landingSections,
        private HomepageLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
    ) {}

    // Get: Loads the homepage landing page state. //
    public function getLandingPageState(): HomepageLandingPageState
    {
        $page = $this->loadLandingPage();
        return new HomepageLandingPageState(
            trim((string) ($page->title ?? '')),
            trim((string) ($page->slug ?? '')),
            $this->landingSections->toInput($this->loadLandingSections((int) $page->id)),
        );
    }

    // Post: Updates the homepage landing page state. //
    public function updateLandingPage(array $post, array $files): HomepageLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections);
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        return $this->getLandingPageState();
    }

    // Loads the fixed homepage page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::PAGE_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the stored homepage sections by type. //
    private function loadLandingSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Stores one uploaded homepage image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated homepage sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->updatePageSection($section);
        }
    }

    // Converts one form value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}

