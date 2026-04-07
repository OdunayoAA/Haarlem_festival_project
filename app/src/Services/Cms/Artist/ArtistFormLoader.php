<?php

namespace App\Services\Cms\Artist;

use App\Exceptions\ConflictException;
use App\Mappers\CmsMapper\ArtistFormMapper;
use App\Models\Artist;
use App\Models\ArtistDetails;
use App\Models\Cms\ArtistFormState;
use App\Models\Cms\ArtistFormData;
use App\Models\Cms\ArtistFormErrors;
use App\Models\Cms\ArtistFormOptions;
use App\Models\Cms\ManagedArtist;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Repositories\Session\ISessionRepository;
use App\Repositories\Session\SessionRepository;
use App\Services\Artist\ArtistService;
use App\Services\Artist\IArtistService;
use App\Services\Cms\Page\CmsPageEditorService;
use App\Services\Cms\Page\ICmsPageEditorService;
use App\Services\Event\EventService;
use App\Services\Event\IEventService;

final class ArtistFormLoader implements IArtistFormLoader
{
    public static function createDefault(): self
    {
        $artistService = ArtistService::createDefault();
        $pageRepository = new PageRepository();
        $pageSectionRepository = new PageSectionRepository();
        $eventService = EventService::createDefault();
        $sessionRepository = new SessionRepository();
        $uploadMapper = new \App\Mappers\CmsMapper\ArtistUploadMapper();
        $cmsPageService = \App\Services\Cms\Page\CmsPageService::createDefault();

        return new self(
            artistService: $artistService,
            eventService: $eventService,
            sessionRepository: $sessionRepository,
            pageRepository: $pageRepository,
            pageSectionRepository: $pageSectionRepository,
            cmsPageEditorService: CmsPageEditorService::createDefault($cmsPageService),
            formMapper: new ArtistFormMapper(),
            detailPageService: new ArtistDetailPageService($pageRepository, $pageSectionRepository),
            validator: new ArtistFormValidator(
                $artistService,
                $eventService,
                $pageRepository,
                $uploadMapper,
            ),
        );
    }

    public function __construct(
        private IArtistService $artistService,
        private IEventService $eventService,
        private ISessionRepository $sessionRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private ICmsPageEditorService $cmsPageEditorService,
        private ArtistFormMapper $formMapper,
        private IArtistDetailPageService $detailPageService,
        private IArtistFormValidator $validator,
    ) {}

    // Loads the artist library rows for the admin screen. //
    public function getManagedArtists(): array
    {
        $sessionsById = $this->sessionsById();

        return array_map(
            fn(Artist $artist): ManagedArtist => $this->managedArtist($artist, $sessionsById),
            $this->artistService->findForDanceCms(),
        );
    }

    // Loads the metadata needed to build the artist form. //
    public function getArtistFormOptions(): ArtistFormOptions
    {
        return $this->formMapper->mapFormOptions();
    }

    // Loads the clean create state for the artist form. //
    public function getCreateFormState(): ArtistFormState
    {
        return $this->formState(
            null,
            ArtistFormData::empty($this->formMapper->getDanceArtistMediaSlotDefinitions()),
            ArtistFormErrors::empty(),
            $this->templateDetailBlocks(),
        );
    }

    // Loads the clean edit state for the artist form. //
    public function getEditFormState(int $artistId): ArtistFormState
    {
        $artist = $this->requireArtist($artistId, 'Artist not found.');

        return $this->formState(
            $artistId,
            $this->formDataForArtist($artist),
            ArtistFormErrors::empty(),
            $this->detailBlocksForArtist($artist),
        );
    }

    // Builds the submitted create state for the artist form. //
    public function getSubmittedCreateFormState(array $request, array $files): ArtistFormState
    {
        return $this->submittedState(
            null,
            ArtistFormData::fromRequest($request, $files, $this->formMapper->getDanceArtistMediaSlotDefinitions()),
            $request,
            $files,
        );
    }

    // Builds the submitted edit state for the artist form. //
    public function getSubmittedEditFormState(int $artistId, array $request, array $files): ArtistFormState
    {
        return $this->submittedState(
            $artistId,
            ArtistFormData::fromRequest($request, $files, $this->formMapper->getDanceArtistMediaSlotDefinitions()),
            $request,
            $files,
        );
    }

    // Builds one artist library row from the live linked records. //
    private function managedArtist(Artist $artist, array $sessionsById): ManagedArtist
    {
        $sessionIds = $artist->id !== null ? $this->artistService->findSessionIdsByArtistId($artist->id) : [];
        $page = $this->detailPageService->findDetailPage($artist);

        return $this->formMapper->mapManagedArtist(
            $artist,
            count($sessionIds),
            $this->eventTypeNames($sessionIds, $sessionsById),
            $page?->id,
            $page?->id !== null ? count($this->pageSectionRepository->findByPageId($page->id)) : 0,
        );
    }

    // Builds the typed form data for one stored artist. //
    private function formDataForArtist(Artist $artist): ArtistFormData
    {
        $artistDetails = $this->requireArtistDetails($artist);

        return $this->formMapper->mapFormData(
            $artistDetails->artist,
            $artistDetails->albums,
            $artistDetails->media,
            $artistDetails->stats,
        );
    }

    // Builds the submitted form state from the request payload. //
    private function submittedState(?int $artistId, ArtistFormData $form, array $request, array $files): ArtistFormState
    {
        $artist = $artistId !== null ? $this->requireArtist($artistId, 'Artist not found.') : null;

        return $this->formState(
            $artistId,
            $form,
            $this->validator->validate($form, $artistId),
            $this->submittedDetailBlocks($artist, $request, $files),
        );
    }

    // Builds the typed artist form state used by the create and edit screens. //
    private function formState(?int $artistId, ArtistFormData $form, ArtistFormErrors $errors, array $detailBlocks): ArtistFormState
    {
        return new ArtistFormState(
            id: $artistId,
            form: $form,
            options: $this->formMapper->mapFormOptions(),
            errors: $errors,
            detailBlocks: $detailBlocks,
        );
    }

    // Builds the clean template blocks used by the create form. //
    private function templateDetailBlocks(): array
    {
        return $this->cmsPageEditorService->buildTemplateBlocks($this->requireDetailPageDefinitionId());
    }

    // Builds the stored artist detail blocks used by the edit form. //
    private function detailBlocksForArtist(Artist $artist): array
    {
        $page = $this->detailPageService->findDetailPage($artist);

        return $page === null ? $this->templateDetailBlocks() : $this->cmsPageEditorService->buildPageBlocks($page);
    }

    // Builds the submitted detail blocks from the live page or template. //
    private function submittedDetailBlocks(?Artist $artist, array $request, array $files): array
    {
        $page = $artist !== null ? $this->detailPageService->findDetailPage($artist) : null;

        if ($page !== null) {
            return $this->cmsPageEditorService->buildSubmittedPageBlocks($page, $request, $files);
        }

        return $this->cmsPageEditorService->buildSubmittedTemplateBlocks($this->requireDetailPageDefinitionId(), $request, $files);
    }

    // Loads one artist or throws the CMS message. //
    private function requireArtist(int $artistId, string $message): Artist
    {
        $artist = $this->artistService->findById($artistId);

        if ($artist !== null) {
            return $artist;
        }

        throw new NotFoundException($message);
    }

    // Loads the stored artist details used by the artist form. //
    private function requireArtistDetails(Artist $artist): ArtistDetails
    {
        $artistDetails = $this->artistService->getArtistDetailsById((int) ($artist->id ?? 0));

        if ($artistDetails !== null) {
            return $artistDetails;
        }

        throw new NotFoundException('Artist details could not be loaded.');
    }

    // Resolves the stored artist detail-page definition id. //
    private function requireDetailPageDefinitionId(): int
    {
        $pageDefinitionId = $this->pageRepository->findPageDefinitionIdByCode('detail-dance-artist');

        if ($pageDefinitionId !== null) {
            return $pageDefinitionId;
        }

        throw new ConflictException('The Dance artist page template is missing in the CMS.');
    }

    // Loads all live sessions keyed by id for the artist library labels. //
    private function sessionsById(): array
    {
        $eventIds = array_values(array_map(
            static fn($event): int => (int) ($event->id ?? 0),
            $this->eventService->findAll(),
        ));
        $sessionsById = [];

        foreach ($this->sessionRepository->findByEventIds($eventIds) as $session) {
            $sessionsById[$session->id] = $session;
        }

        return $sessionsById;
    }

    // Resolves the event type labels linked to one artist through its sessions. //
    private function eventTypeNames(array $sessionIds, array $sessionsById): array
    {
        $eventIds = [];

        foreach ($sessionIds as $sessionId) {
            if (isset($sessionsById[$sessionId])) {
                $eventIds[] = $sessionsById[$sessionId]->eventId;
            }
        }

        $labels = [];

        foreach ($this->eventService->findByIds(array_values(array_unique($eventIds))) as $event) {
            $label = trim((string) ($event->eventTypeName ?? ''));

            if ($label !== '') {
                $labels[] = $label;
            }
        }

        $labels = array_values(array_unique($labels));
        sort($labels);

        return $labels;
    }
}
use App\Exceptions\NotFoundException;
