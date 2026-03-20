<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageType;
use App\Framework\Controller;
use App\Models\Cms\CmsPageFormErrors;
use App\Models\Cms\CmsPageFormInput;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\ViewModels\Admin\Pages\PageFormViewModel;
use App\ViewModels\Admin\Pages\PageListItemViewModel;
use RuntimeException;

class PagesAdminController extends Controller
{
    private ICmsPageService $cmsPageService;

    public function __construct(?ICmsPageService $cmsPageService = null)
    {
        $this->cmsPageService = $cmsPageService ?? new CmsPageService();
    }

    public static function createDefault(): self
    {
        return new self(new CmsPageService());
    }

    // Loads the shared CMS page library for fixed and landing pages.
    public function index(): void
    {
        $this->admin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedPageType = trim((string) ($_GET['page_type'] ?? CmsPageType::All->value));
        $landingPageItems = [];
        $fixedPageItems = [];
        $csrfToken = $this->csrfToken();

        try {
            $pages = $this->cmsPageService->getPages();
            $pageItems = array_map(
                static fn($page): PageListItemViewModel => PageListItemViewModel::fromPage($page),
                array_filter(
                    $pages,
                    static fn($page): bool => $page->event_id === null
                )
            );

            $pageItems = array_values(array_filter(
                $pageItems,
                fn(PageListItemViewModel $page): bool => $this->matchesPageFilters(
                    $page,
                    $selectedEventType,
                    $selectedPageType,
                )
            ));

            foreach ($pageItems as $pageItem) {
                if ($pageItem->eventType !== '') {
                    $landingPageItems[] = $pageItem;
                    continue;
                }

                $fixedPageItems[] = $pageItem;
            }
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
        }

        $this->view('admin/pages/index', [
            'fixedPageItems' => $fixedPageItems,
            'landingPageItems' => $landingPageItems,
            'eventPageItems' => [],
            'csrfToken' => $csrfToken,
        ]);
    }

    // Loads the create-page screen with the shared CMS page form options.
    public function create(): void
    {
        $this->admin();
        $this->renderCreateForm(CmsPageFormInput::empty(), CmsPageFormErrors::empty());
    }

    // Stores a new shared CMS page from the typed admin form input.
    public function store(): void
    {
        $this->admin();
        $input = CmsPageFormInput::fromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $errors = $this->cmsPageService->validatePageFormInput($input);

            if ($errors->hasAny()) {
                $this->renderCreateForm($input, $errors);
                return;
            }

            $this->cmsPageService->createPageFromInput($input, (int) ($_SESSION['user']['id'] ?? 1));
            $this->ok('/admin/pages', 'Page created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderCreateForm($input, new CmsPageFormErrors(form: $exception->getMessage()));
        }
    }

    // Loads one shared CMS page into the edit form.
    public function edit(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $page = $this->cmsPageService->getPageById($id);

            if ($page === null) {
                $this->fail('/admin/pages', 'Page not found.');
                return;
            }

            if ($page->event_id !== null) {
                $this->ok('/admin/events/' . (int) $page->event_id . '/edit');
                return;
            }

            $this->renderEditForm((int) $page->id, $this->cmsPageService->buildPageFormInputFromPage($page), CmsPageFormErrors::empty());
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Updates one shared CMS page from the typed admin form input.
    public function update(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);
        $input = CmsPageFormInput::fromRequest($_POST);

        try {
            $this->requireCsrfToken();
            $page = $this->cmsPageService->getPageById($id);

            if ($page !== null && $page->event_id !== null) {
                $this->fail('/admin/events/' . (int) $page->event_id . '/edit', 'Event detail pages are managed through the shared event CMS.');
                return;
            }

            $errors = $this->cmsPageService->validatePageFormInput($input, $id);

            if ($errors->hasAny()) {
                $this->renderEditForm($id, $input, $errors);
                return;
            }

            $this->cmsPageService->updatePageFromInput($id, $input);
            $this->ok('/admin/pages', 'Page updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $this->renderEditForm($id, $input, new CmsPageFormErrors(form: $exception->getMessage()));
        }
    }

    // Deletes one shared CMS page and sends admin back to the page library.
    public function delete(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $page = $this->cmsPageService->getPageById($id);

            if ($page === null) {
                $this->fail('/admin/pages', 'Page not found.');
                return;
            }

            if ($page->event_id !== null) {
                $this->fail('/admin/events/' . (int) $page->event_id . '/edit', 'Event detail pages are managed through the shared event CMS.');
                return;
            }

            $this->cmsPageService->deletePage($id);
            $this->ok('/admin/pages', 'Page deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    // Applies the current admin page-library filters to one page card.
    private function matchesPageFilters(
        PageListItemViewModel $page,
        string $selectedEventType,
        string $selectedPageType,
    ): bool {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        if ($selectedPageType !== '' && $selectedPageType !== CmsPageType::All->value && $page->pageType !== $selectedPageType) {
            return false;
        }

        return true;
    }

    // Renders the create-page screen with the typed page form viewmodel.
    private function renderCreateForm(CmsPageFormInput $input, CmsPageFormErrors $errors): void
    {
        $viewModel = PageFormViewModel::forCreate(
            input: $input,
            options: $this->cmsPageService->getPageFormOptions(),
            errors: $errors,
        );

        $this->view('admin/pages/create', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Renders the edit-page screen with the typed page form viewmodel.
    private function renderEditForm(int $id, CmsPageFormInput $input, CmsPageFormErrors $errors): void
    {
        $viewModel = PageFormViewModel::forEdit(
            id: $id,
            input: $input,
            options: $this->cmsPageService->getPageFormOptions(),
            errors: $errors,
        );

        $this->view('admin/pages/edit', [
            'viewModel' => $viewModel,
            'csrfToken' => $this->csrfToken(),
        ]);
    }

    // Protects the shared CMS pages area so only admins can use it.
    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
