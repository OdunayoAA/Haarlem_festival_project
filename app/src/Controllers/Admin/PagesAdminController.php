<?php

namespace App\Controllers\Admin;

use App\Enum\CmsPageKind;
use App\Enum\EventType;
use App\Framework\Controller;
use App\Models\Event;
use App\Models\Page;
use App\Services\Cms\CmsPageService;
use App\Services\Cms\ICmsPageService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;
use App\ViewModels\Admin\AdminSelectOptionViewModel;
use App\ViewModels\Admin\Pages\PageFormViewModel;
use App\ViewModels\Admin\Pages\PageListItemViewModel;
use RuntimeException;

class PagesAdminController extends Controller
{
    private ICmsPageService $cmsPageService;
    private IEventService $eventService;

    public function __construct(
        ?ICmsPageService $cmsPageService = null,
        ?IEventService $eventService = null,
    ) {
        $this->cmsPageService = $cmsPageService ?? new CmsPageService();
        $this->eventService = $eventService ?? new EventService();
    }

    public static function createDefault(): self
    {
        return new self(new CmsPageService(), new EventService());
    }

    public function index(): void
    {
        $this->admin();
        $selectedEventType = trim((string) ($_GET['event_type'] ?? ''));
        $selectedPageKind = trim((string) ($_GET['page_kind'] ?? CmsPageKind::All->value));
        $landingPageItems = [];
        $eventPageItems = [];
        $fixedPageItems = [];
        $csrfToken = $this->csrfToken();

        try {
            $pages = $this->cmsPageService->getPages();

            $pageItems = array_map(
                fn(Page $page): PageListItemViewModel => $this->mapPageToListItemViewModel($page),
                $pages
            );

            $pageItems = array_values(array_filter(
                $pageItems,
                fn(PageListItemViewModel $page): bool => $this->matchesPageFilters(
                    $page,
                    $selectedEventType,
                    $selectedPageKind,
                )
            ));

            foreach ($pageItems as $pageItem) {
                if ($pageItem->eventId !== '') {
                    $eventPageItems[] = $pageItem;
                    continue;
                }

                if ($pageItem->eventType !== '') {
                    $landingPageItems[] = $pageItem;
                    continue;
                }

                $fixedPageItems[] = $pageItem;
            }
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
        }

        require __DIR__ . '/../../Views/admin/pages/index.php';
    }

    public function create(): void
    {
        $this->admin();
        $csrfToken = $this->csrfToken();

        $viewModel = new PageFormViewModel(
            id: null,
            heading: 'Create Page',
            formAction: '/admin/pages/store',
            inputs: [
                'event_id' => '',
                'event_type_id' => '',
                'title' => '',
                'slug' => '',
            ],
            errors: [],
            eventTypeOptions: $this->eventTypeOptions(''),
            eventOptions: $this->eventOptions(''),
        );

        require __DIR__ . '/../../Views/admin/pages/create.php';
    }

    public function store(): void
    {
        $this->admin();

        $inputs = [
            'event_id' => trim($_POST['event_id'] ?? ''),
            'event_type_id' => trim($_POST['event_type_id'] ?? ''),
            'title' => trim($_POST['title'] ?? ''),
            'slug' => trim($_POST['slug'] ?? ''),
        ];

        try {
            $this->requireCsrfToken();
            $errors = $this->validatePageInputs($inputs);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = new PageFormViewModel(
                    id: null,
                    heading: 'Create Page',
                    formAction: '/admin/pages/store',
                    inputs: $inputs,
                    errors: $errors,
                    eventTypeOptions: $this->eventTypeOptions($inputs['event_type_id']),
                    eventOptions: $this->eventOptions($inputs['event_id']),
                );

                require __DIR__ . '/../../Views/admin/pages/create.php';
                return;
            }

            $page = new Page(
                id: null,
                event_id: $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
                event_type_id: $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
                title: $inputs['title'] !== '' ? $inputs['title'] : null,
                slug: $inputs['slug'] !== '' ? $inputs['slug'] : null,
                created_by: (int) ($_SESSION['user']['id'] ?? 1),
            );

            $this->cmsPageService->createPage($page);
            $this->ok('/admin/pages', 'Page created successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $csrfToken = $this->csrfToken();
            $viewModel = new PageFormViewModel(
                id: null,
                heading: 'Create Page',
                formAction: '/admin/pages/store',
                inputs: $inputs,
                errors: [],
                eventTypeOptions: $this->eventTypeOptions($inputs['event_type_id']),
                eventOptions: $this->eventOptions($inputs['event_id']),
            );

            require __DIR__ . '/../../Views/admin/pages/create.php';
        }
    }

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

            $viewModel = new PageFormViewModel(
                id: $page->id,
                heading: 'Edit Page #' . (int) $page->id,
                formAction: '/admin/pages/' . (int) $page->id . '/update',
                inputs: [
                    'event_id' => $page->event_id !== null ? (string) $page->event_id : '',
                    'event_type_id' => $page->event_type_id !== null ? (string) $page->event_type_id : '',
                    'title' => $page->title ?? '',
                    'slug' => $page->slug ?? '',
                ],
                errors: [],
                eventTypeOptions: $this->eventTypeOptions($page->event_type_id !== null ? (string) $page->event_type_id : ''),
                eventOptions: $this->eventOptions($page->event_id !== null ? (string) $page->event_id : ''),
            );
            $csrfToken = $this->csrfToken();

            require __DIR__ . '/../../Views/admin/pages/edit.php';
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();

        $id = (int) ($vars['id'] ?? 0);

        try {
            $this->requireCsrfToken();
            $existingPage = $this->cmsPageService->getPageById($id);

            if ($existingPage === null) {
                $this->fail('/admin/pages', 'Page not found.');
                return;
            }

            $inputs = [
                'event_id' => trim($_POST['event_id'] ?? ''),
                'event_type_id' => trim($_POST['event_type_id'] ?? ''),
                'title' => trim($_POST['title'] ?? ''),
                'slug' => trim($_POST['slug'] ?? ''),
            ];

            $errors = $this->validatePageInputs($inputs);

            if ($errors !== []) {
                $csrfToken = $this->csrfToken();
                $viewModel = new PageFormViewModel(
                    id: $existingPage->id,
                    heading: 'Edit Page #' . (int) $existingPage->id,
                    formAction: '/admin/pages/' . (int) $existingPage->id . '/update',
                    inputs: $inputs,
                    errors: $errors,
                    eventTypeOptions: $this->eventTypeOptions($inputs['event_type_id']),
                    eventOptions: $this->eventOptions($inputs['event_id']),
                );

                require __DIR__ . '/../../Views/admin/pages/edit.php';
                return;
            }

            $updatedPage = new Page(
                id: $existingPage->id,
                event_id: $inputs['event_id'] !== '' ? (int) $inputs['event_id'] : null,
                event_type_id: $inputs['event_type_id'] !== '' ? (int) $inputs['event_type_id'] : null,
                title: $inputs['title'] !== '' ? $inputs['title'] : null,
                slug: $inputs['slug'] !== '' ? $inputs['slug'] : null,
                created_by: $existingPage->created_by,
                event_type: $existingPage->eventType,
                sections: $existingPage->sections,
            );

            $this->cmsPageService->updatePage($updatedPage);
            $this->ok('/admin/pages', 'Page updated successfully.');
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());
            $csrfToken = $this->csrfToken();
            $viewModel = new PageFormViewModel(
                id: $id,
                heading: 'Edit Page #' . $id,
                formAction: '/admin/pages/' . $id . '/update',
                inputs: [
                    'event_id' => trim($_POST['event_id'] ?? ''),
                    'event_type_id' => trim($_POST['event_type_id'] ?? ''),
                    'title' => trim($_POST['title'] ?? ''),
                    'slug' => trim($_POST['slug'] ?? ''),
                ],
                errors: [],
                eventTypeOptions: $this->eventTypeOptions(trim($_POST['event_type_id'] ?? '')),
                eventOptions: $this->eventOptions(trim($_POST['event_id'] ?? '')),
            );

            require __DIR__ . '/../../Views/admin/pages/edit.php';
        }
    }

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

            $this->cmsPageService->deletePage($id);
            $this->ok('/admin/pages', 'Page deleted successfully.');
        } catch (RuntimeException $exception) {
            $this->fail('/admin/pages', $exception->getMessage());
        }
    }

    /**
     * @param array<string, string> $inputs
     * @return array<string, string>
     */
    private function validatePageInputs(array $inputs): array
    {
        $errors = [];

        if ($inputs['event_id'] !== '' && !ctype_digit($inputs['event_id'])) {
            $errors['event_id'] = 'Event ID must be a number.';
        }

        if ($inputs['event_type_id'] !== '' && !ctype_digit($inputs['event_type_id'])) {
            $errors['event_type_id'] = 'Event Type ID must be a number.';
        }

        if ($inputs['title'] !== '' && mb_strlen($inputs['title']) > 200) {
            $errors['title'] = 'Title cannot be longer than 200 characters.';
        }

        if ($inputs['slug'] !== '' && mb_strlen($inputs['slug']) > 200) {
            $errors['slug'] = 'Slug cannot be longer than 200 characters.';
        }

        if ($inputs['event_id'] === '' && $inputs['event_type_id'] === '' && $inputs['slug'] === '') {
            $errors['form'] = 'Please provide at least an event type or a slug.';
        }

        return $errors;
    }

    private function mapPageToListItemViewModel(Page $page): PageListItemViewModel
    {
        return new PageListItemViewModel(
            id: $page->id ?? 0,
            title: $page->title ?? '',
            slug: $page->slug ?? '',
            eventType: $page->eventType,
            eventId: $page->event_id !== null ? (string) $page->event_id : '',
            sectionsCount: count($page->sections),
        );
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private function eventTypeOptions(string $selectedValue): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'No event type / fixed page', $selectedValue === ''),
        ];

        foreach (EventType::cases() as $eventType) {
            $value = (string) $eventType->id();
            $options[] = new AdminSelectOptionViewModel(
                value: $value,
                label: $eventType->label(),
                selected: $selectedValue === $value,
            );
        }

        return $options;
    }

    /**
     * @return AdminSelectOptionViewModel[]
     */
    private function eventOptions(string $selectedValue): array
    {
        $options = [
            new AdminSelectOptionViewModel('', 'No linked event', $selectedValue === ''),
        ];

        foreach ($this->eventService->findAll() as $event) {
            $eventType = EventType::fromId($event->event_type_id);
            $options[] = new AdminSelectOptionViewModel(
                value: (string) ($event->id ?? 0),
                label: $this->eventOptionLabel($event, $eventType),
                selected: $selectedValue === (string) ($event->id ?? 0),
            );
        }

        return $options;
    }

    private function eventOptionLabel(Event $event, ?EventType $eventType): string
    {
        $prefix = $eventType !== null ? '[' . $eventType->label() . '] ' : '';
        return $prefix . $event->title . ' (#' . (int) ($event->id ?? 0) . ')';
    }

    private function matchesPageFilters(
        PageListItemViewModel $page,
        string $selectedEventType,
        string $selectedPageKind,
    ): bool {
        if ($selectedEventType !== '' && strcasecmp($page->eventType, $selectedEventType) !== 0) {
            return false;
        }

        $pageKind = $this->pageKindForListItem($page);

        if ($selectedPageKind !== '' && $selectedPageKind !== CmsPageKind::All->value && $pageKind !== $selectedPageKind) {
            return false;
        }

        return true;
    }

    private function pageKindForListItem(PageListItemViewModel $page): string
    {
        if ($page->eventId !== '') {
            return CmsPageKind::EventDetail->value;
        }

        if ($page->eventType !== '') {
            return CmsPageKind::Landing->value;
        }

        return CmsPageKind::Fixed->value;
    }

    private function admin(): void
    {
        $this->requireRole('admin');
    }
}
