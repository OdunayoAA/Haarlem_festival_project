<?php

namespace App\Services\Admin\Dance;

use App\Enum\EventType;
use App\Exceptions\NotFoundException;
use App\Mappers\Dance\DanceLandingRequestMapper;
use App\Mappers\Dance\DanceLandingSectionMapper;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Dance\DanceArtistPageState;
use App\Models\Admin\Dance\DanceFestivalPassInput;
use App\Models\Admin\Dance\DanceLandingPageState;
use App\Models\Admin\Event\AdminEventFormState;
use App\Models\Database\Content\Page;
use App\Models\Database\Commerce\FestivalPass;
use App\Repositories\FestivalPass\FestivalPassRepository;
use App\Repositories\FestivalPass\IFestivalPassRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Event\EventCrudService;
use App\Services\Admin\Support\AdminUploadStorage;

final class DanceAdminService implements IDanceAdminService
{
    private const LANDING_CODE = 'landing-dance';

    public static function createDefault(): self
    {
        $uploads = new AdminUploadStorage();
        return new self(
            new PageRepository(),
            new PageSectionRepository(),
            new FestivalPassRepository(),
            new DanceLandingSectionMapper(),
            new DanceLandingRequestMapper($uploads),
            $uploads,
            EventCrudService::createDefault(EventType::Dance),
            DanceArtistCrudService::createDefault(),
            DanceArtistPageService::createDefault(),
        );
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private IFestivalPassRepository $festivalPassRepository,
        private DanceLandingSectionMapper $landingSections,
        private DanceLandingRequestMapper $landingRequests,
        private AdminUploadStorage $uploads,
        private EventCrudService $events,
        private DanceArtistCrudService $artists,
        private IDanceArtistPageService $artistPages,
    ) {}

    // Get: Loads the Dance landing page state. //
    public function getLandingPageState(): DanceLandingPageState
    {
        $page = $this->loadLandingPage();
        return new DanceLandingPageState(
            trim((string) ($page->title ?? '')),
            trim((string) ($page->slug ?? '')),
            $this->landingSections->toInput($this->loadLandingSections((int) $page->id), $this->loadFestivalPasses()),
        );
    }

    // Post: Updates the Dance landing page state. //
    public function updateLandingPage(array $post, array $files): DanceLandingPageState
    {
        $page = $this->loadLandingPage();
        $sections = $this->loadLandingSections((int) $page->id);
        $stored = $this->landingSections->toInput($sections, $this->loadFestivalPasses());
        $input = $this->landingRequests->fromRequest($post, $files, $stored);
        $this->landingSections->apply($sections, $input, fn(string $path, mixed $file): ?string => $this->storePath($path, $file));
        $this->saveSections($sections);
        $this->saveFestivalPasses($this->mapFestivalPasses($post, $files, $stored->passes->items));
        return $this->getLandingPageState();
    }

    // Get: Loads the Dance event list. //
    public function getEvents(): array
    {
        return $this->events->getEvents();
    }

    // Get: Loads the Dance create-event state. //
    public function getCreateEventState(): AdminEventFormState
    {
        return $this->events->getCreateState();
    }

    // Post: Loads the submitted Dance create-event state. //
    public function getSubmittedCreateEventState(array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Dance edit-event state. //
    public function getEditEventState(int $eventId): AdminEventFormState
    {
        return $this->events->getEditState($eventId);
    }

    // Post: Loads the submitted Dance edit-event state. //
    public function getSubmittedEditEventState(int $eventId, array $post, array $files): AdminEventFormState
    {
        return $this->events->getSubmittedEditState($eventId, $post, $files);
    }

    // Post: Stores one Dance event. //
    public function createEvent(AdminEventFormState $state, int $userId): int
    {
        return $this->events->create($state, $userId);
    }

    // Post: Updates one Dance event. //
    public function updateEvent(AdminEventFormState $state): bool
    {
        return $this->events->update($state);
    }

    // Post: Deletes one Dance event. //
    public function deleteEvent(int $eventId): void
    {
        $this->events->delete($eventId);
    }

    // Get: Loads the Dance artist list. //
    public function getArtists(): array
    {
        return $this->artists->getArtists();
    }

    // Get: Loads the Dance create-artist state. //
    public function getCreateArtistState(): AdminArtistFormState
    {
        return $this->artists->getCreateState();
    }

    // Post: Loads the submitted Dance create-artist state. //
    public function getSubmittedCreateArtistState(array $post, array $files): AdminArtistFormState
    {
        return $this->artists->getSubmittedCreateState($post, $files);
    }

    // Get: Loads one Dance edit-artist state. //
    public function getEditArtistState(int $artistId): AdminArtistFormState
    {
        return $this->artists->getEditState($artistId);
    }

    // Post: Loads the submitted Dance edit-artist state. //
    public function getSubmittedEditArtistState(int $artistId, array $post, array $files): AdminArtistFormState
    {
        return $this->artists->getSubmittedEditState($artistId, $post, $files);
    }

    // Post: Stores one Dance artist. //
    public function createArtist(AdminArtistFormState $state, int $userId): int
    {
        return $this->artists->create($state, $userId);
    }

    // Post: Updates one Dance artist. //
    public function updateArtist(AdminArtistFormState $state): bool
    {
        return $this->artists->update($state);
    }

    // Post: Deletes one Dance artist. //
    public function deleteArtist(int $artistId): void
    {
        $this->artists->delete($artistId);
    }

    // Get: Loads one Dance artist detail page state. //
    public function getArtistPageState(int $artistId): DanceArtistPageState
    {
        return $this->artistPages->getArtistPageState($artistId);
    }

    // Post: Updates one Dance artist detail page state. //
    public function updateArtistPage(int $artistId, array $post, array $files): DanceArtistPageState
    {
        return $this->artistPages->updateArtistPage($artistId, $post);
    }

    // Loads the Dance landing page row. //
    private function loadLandingPage(): Page
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::LANDING_CODE);
        if ($page !== null) {
            return $page;
        }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the stored Dance landing sections by type. //
    private function loadLandingSections(int $pageId): array
    {
        $items = [];
        foreach ($this->pageSectionRepository->findPageSectionsByPageId($pageId) as $section) {
            $items[$section->sectionType] = $section;
        }
        return $items;
    }

    // Stores the uploaded Dance landing image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullable($value);
    }

    // Stores the updated Dance landing sections. //
    private function saveSections(array $sections): void
    {
        foreach ($sections as $section) {
            $this->pageSectionRepository->updatePageSection($section);
        }
    }

    /**
     * @return FestivalPass[]
     */
    private function loadFestivalPasses(): array
    {
        return $this->festivalPassRepository->findByEventTypeId(EventType::Dance->id());
    }

    /**
     * @param DanceFestivalPassInput[] $stored
     * @return DanceFestivalPassInput[]
     */
    private function mapFestivalPasses(array $post, array $files, array $stored): array
    {
        return array_map(fn(DanceFestivalPassInput $item): DanceFestivalPassInput => $this->mapFestivalPass($post, $files, $item), $stored);
    }

    private function mapFestivalPass(array $post, array $files, DanceFestivalPassInput $item): DanceFestivalPassInput
    {
        $prefix = 'pass_' . $item->id;
        return new DanceFestivalPassInput(
            $item->id,
            $this->text($post, $prefix . '_title', $item->title),
            $this->text($post, $prefix . '_subtitle', $item->subtitle),
            $this->text($post, $prefix . '_price', $item->price),
            $this->text($post, $prefix . '_badge_text', $item->badgeText),
            $this->text($post, $prefix . '_disclaimer', $item->disclaimer),
            $this->text($post, $prefix . '_image_url', $item->imageUrl),
            $this->uploads->mapUpload($files, $prefix . '_image_upload'),
            $this->text($post, $prefix . '_button_text', $item->buttonText),
            $item->sortOrder,
        );
    }

    /**
     * @param DanceFestivalPassInput[] $items
     */
    private function saveFestivalPasses(array $items): void
    {
        foreach ($items as $item) {
            $this->festivalPassRepository->update($this->festivalPass($item));
        }
    }

    private function festivalPass(DanceFestivalPassInput $item): FestivalPass
    {
        return new FestivalPass(
            $item->id,
            EventType::Dance->id(),
            $item->title,
            $this->nullable($item->subtitle),
            null,
            (float) $item->price,
            $this->nullable($item->badgeText),
            $this->nullable($item->disclaimer),
            $this->storePath($item->imageUrl, $item->imageUpload),
            $this->nullable($item->buttonText),
            $item->sortOrder,
        );
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }

    // Converts one form value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}

