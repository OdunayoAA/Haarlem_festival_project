<?php

namespace App\Services\Admin\Homepage;

use App\Exceptions\NotFoundException;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Content\EditableSectionInput;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminSectionUpdater;
use App\Services\Admin\Support\AdminUploadStorage;

final class HomepageAdminService implements IHomepageAdminService
{
    private const PAGE_CODE = 'fixed-home';

    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository(), new AdminSectionUpdater(new AdminUploadStorage()));
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private AdminSectionUpdater $sectionUpdater,
    ) {}

    // Get: Loads the homepage CMS state. //
    public function getPageState(): EditablePageState
    {
        $page = $this->loadLandingPage();
        return new EditablePageState($page, $this->mapSectionsToEditableInputs((int) $page->id));
    }

    // Post: Updates the homepage CMS state. //
    public function updatePage(array $post, array $files): EditablePageState
    {
        $page = $this->loadLandingPage();
        $this->updateLandingSections((int) $page->id, $post['sections'] ?? [], $files['sections'] ?? null);
        return $this->getPageState();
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

    // Loads the editable homepage section rows. //
    private function mapSectionsToEditableInputs(int $pageId): array
    {
        return array_map(static fn(PageSection $section): EditableSectionInput => EditableSectionInput::fromSection($section), $this->loadStoredSections($pageId));
    }

    // Saves the posted homepage section rows. //
    private function updateLandingSections(int $pageId, mixed $sections, mixed $uploads): void
    {
        $stored = $this->loadStoredSections($pageId);
        $this->sectionUpdater->syncSubmittedSections($stored, $this->sectionUpdater->mapSubmittedSections($sections, $uploads));
        $this->persistUpdatedSections($stored);
    }

    // Loads the stored homepage section rows. //
    private function loadStoredSections(int $pageId): array
    {
        return $this->pageSectionRepository->findByPageId($pageId);
    }

    // Stores the synced homepage section rows. //
    private function persistUpdatedSections(array $sections): void
    {
        array_walk($sections, fn(PageSection $section): bool => $this->pageSectionRepository->update($section));
    }
}
