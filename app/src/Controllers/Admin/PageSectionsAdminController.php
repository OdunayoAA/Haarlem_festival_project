<?php

namespace App\Controllers\Admin;

use App\Framework\Controller;
use App\Models\Cms\CmsSectionFormErrors;
use App\Models\Page;
use App\Models\PageSection;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\CmsSectionFormService;
use App\Services\Cms\ICmsPageService;
use App\Services\Cms\ICmsSectionFormService;
use App\ViewModels\Admin\PageSections\PageSectionEditViewModel;
use App\ViewModels\Admin\PageSections\PageSectionIndexViewModel;
use RuntimeException;

final class PageSectionsAdminController extends Controller
{
    public function __construct(
        private ?ICmsPageService $cmsPageService = null,
        private ?ICmsSectionFormService $cmsSectionFormService = null,
    ) {
        $this->cmsPageService = $this->cmsPageService ?? new CmsPageService();
        $this->cmsSectionFormService = $this->cmsSectionFormService ?? new CmsSectionFormService($this->cmsPageService);
    }

    public static function createDefault(): self
    {
        $cmsPageService = new CmsPageService();
        return new self($cmsPageService, new CmsSectionFormService($cmsPageService));
    }

    // Loads the shared section library for one page.
    public function index(array $vars = []): void
    {
        $this->admin();
        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $page = $this->requirePage($pageId);
            $viewModel = PageSectionIndexViewModel::fromPage($page, $this->pageDisplayTitle($page));

            $this->view('admin/page-sections/index', [
                'viewModel' => $viewModel,
                'csrfToken' => $this->csrfToken(),
            ]);
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Loads the create-section form for one shared page.
    public function create(array $vars = []): void
    {
        $this->admin();
        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $page = $this->requirePage($pageId);
            $formState = $this->cmsSectionFormService->buildCreateFormState($page, $_GET['section_type'] ?? null);
            $this->renderSectionForm($formState);
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Stores one new section for the selected shared page.
    public function store(array $vars = []): void
    {
        $this->admin();
        $pageId = (int) ($vars['pageId'] ?? 0);

        try {
            $this->requireCsrfToken();
            $page = $this->requirePage($pageId);
            $input = $this->cmsSectionFormService->collectSubmittedInput($page, null, $_POST, $_FILES);
            $errors = $this->cmsSectionFormService->validateFormInput($page, $input);

            if ($errors->hasAny()) {
                $this->renderSectionForm($this->cmsSectionFormService->buildCreateFormStateFromInput($page, $input, $errors));
                return;
            }

            $section = $this->cmsSectionFormService->buildSection($page, null, $input);
            $this->cmsPageService->createSection($section);
            $this->ok('/admin/pages/' . $pageId . '/sections', 'Section created successfully.');
        } catch (RuntimeException $exception) {
            $page = $this->cmsPageService->getPageById($pageId) ?? new Page(id: $pageId);
            $input = $this->cmsSectionFormService->collectSubmittedInput($page, null, $_POST, $_FILES, false);
            $this->error($exception->getMessage());
            $this->renderSectionForm(
                $this->cmsSectionFormService->buildCreateFormStateFromInput(
                    $page,
                    $input,
                    new CmsSectionFormErrors(form: $exception->getMessage()),
                )
            );
        }
    }

    // Loads one shared section into the generic section editor.
    public function edit(array $vars = []): void
    {
        $this->admin();
        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $section = $this->requireSection($sectionId);
            $page = $this->requirePage($section->page_id);
            $formState = $this->cmsSectionFormService->buildEditFormState($page, $section, $_GET['section_type'] ?? null);
            $this->renderSectionForm($formState);
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Updates one shared section after validating the generic section form.
    public function update(array $vars = []): void
    {
        $this->admin();
        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $existingSection = $this->requireSection($sectionId);
            $page = $this->requirePage($existingSection->page_id);
            $input = $this->cmsSectionFormService->collectSubmittedInput($page, $existingSection, $_POST, $_FILES);
            $errors = $this->cmsSectionFormService->validateFormInput($page, $input);

            if ($errors->hasAny()) {
                $this->renderSectionForm($this->cmsSectionFormService->buildEditFormStateFromInput($page, $existingSection, $input, $errors));
                return;
            }

            $section = $this->cmsSectionFormService->buildSection($page, $existingSection, $input);
            $this->cmsPageService->updateSection($section);
            $this->ok('/admin/pages/' . $page->id . '/sections', 'Section updated successfully.');
        } catch (RuntimeException $exception) {
            $existingSection = $this->cmsPageService->getSectionById($sectionId);
            $page = $existingSection !== null ? ($this->cmsPageService->getPageById($existingSection->page_id) ?? new Page(id: $existingSection->page_id)) : new Page();
            $input = $this->cmsSectionFormService->collectSubmittedInput($page, $existingSection, $_POST, $_FILES, false);
            $this->error($exception->getMessage());
            $this->renderSectionForm(
                $this->cmsSectionFormService->buildEditFormStateFromInput(
                    $page,
                    $existingSection ?? new PageSection(page_id: (int) ($page->id ?? 0)),
                    $input,
                    new CmsSectionFormErrors(form: $exception->getMessage()),
                )
            );
        }
    }

    // Deletes one section and returns the admin to that page's section library.
    public function delete(array $vars = []): void
    {
        $this->admin();
        $sectionId = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $section = $this->requireSection($sectionId);
            $this->cmsPageService->deleteSection($sectionId);
            $this->ok('/admin/pages/' . $section->page_id . '/sections', 'Section deleted successfully.');
        } catch (RuntimeException $exception) {
            $redirectTo = isset($section) && $section instanceof PageSection
                ? '/admin/pages/' . $section->page_id . '/sections'
                : '/admin/pages';
            $this->fail($redirectTo, $exception->getMessage());
        }
    }

    // Renders the generic section form from the typed section form state.
    private function renderSectionForm(\App\Models\Cms\CmsSectionFormState $formState): void
    {
        $this->view('admin/page-sections/edit', [
            'viewModel' => PageSectionEditViewModel::fromState($formState),
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Loads one shared page or throws the business-rule message used by the CMS.
    private function requirePage(int $pageId): Page
    {
        $page = $this->cmsPageService->getPageById($pageId);
        if ($page === null) {
            throw new RuntimeException('The selected page could not be found.');
        }
        return $page;
    }

    // Loads one shared section or throws the business-rule message used by the CMS.
    private function requireSection(int $sectionId): PageSection
    {
        $section = $this->cmsPageService->getSectionById($sectionId);
        if ($section === null) {
            throw new RuntimeException('The selected section could not be found.');
        }
        return $section;
    }

    // Builds the page title shown above the section library table.
    private function pageDisplayTitle(Page $page): string
    {
        $title = trim((string) ($page->title ?? ''));
        if ($title !== '') {
            return $title;
        }
        $slug = trim((string) ($page->slug ?? ''));
        if ($slug !== '') {
            return $slug;
        }
        return 'Page ' . (int) ($page->id ?? 0);
    }

    // Protects the shared section CMS so only admins can use it.
    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
