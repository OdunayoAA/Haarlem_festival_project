<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Cms\CmsEventFormInput;
use App\Models\Cms\CmsEventFormOptions;
use App\Models\Cms\CmsEventPassFormInput;
use App\Models\Cms\CmsEventSessionFormInput;
use App\Models\Cms\CmsEventTypeTemplate;
use App\Models\Cms\CmsManagedEvent;
use App\Models\Event;
use App\Models\EventType;
use App\Repositories\EventType\IEventTypeRepository;
use App\Repositories\Hall\IHallRepository;
use App\Repositories\Location\ILocationRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\TicketType\ITicketTypeRepository;
use App\Services\Artist\IArtistService;
use App\Services\Cms\Text\CmsTextSanitizer;

final class CmsEventMapper
{
    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private IEventTypeRepository $eventTypeRepository,
        private ILocationRepository $locationRepository,
        private IHallRepository $hallRepository,
        private ITicketTypeRepository $ticketTypeRepository,
        private IArtistService $artistService,
        private CmsEventMediaSchemaMapper $mediaSchemaMapper = new CmsEventMediaSchemaMapper(),
    ) {}

    // Maps the shared event rows into the admin event library model.
    public function mapManagedEvents(array $events): array
    {
        $managedEvents = [];

        foreach ($events as $event) {
            $page = $event->id !== null ? $this->pageRepository->findByEventId($event->id) : null;
            $sectionsCount = $page?->id !== null ? count($this->pageSectionRepository->findByPageId($page->id)) : 0;

            $managedEvents[] = new CmsManagedEvent(
                event: $event,
                pageId: $page?->id,
                sectionsCount: $sectionsCount,
            );
        }

        return $managedEvents;
    }

    // Maps the shared event-type metadata into the CMS event form options.
    public function mapFormOptions(): CmsEventFormOptions
    {
        $eventTypes = $this->eventTypeRepository->findAll();
        $templates = array_map(
            fn(EventType $eventType): CmsEventTypeTemplate => new CmsEventTypeTemplate(
                eventType: $eventType,
                defaultSectionTypes: $eventType->id !== null ? $this->pageSectionRepository->findDefaultSectionTypesForEventTypeId($eventType->id) : [],
                mediaSlots: $this->mediaSchemaMapper->mapForEventTypeId($eventType->id),
            ),
            $eventTypes,
        );

        return new CmsEventFormOptions(
            eventTypes: $eventTypes,
            templates: $templates,
            locations: $this->locationRepository->findAll(),
            halls: $this->hallRepository->findAll(),
            ticketTypes: $this->ticketTypeRepository->findAll(),
            danceArtists: $this->artistService->findForDanceCms(),
        );
    }

    /**
     * @param CmsEventSessionFormInput[] $sessions
     * @param CmsEventPassFormInput[] $passes
     */
    // Maps one stored event together with its nested CMS rows into the typed event form input.
    public function mapFormInput(Event $event, array $sessions = [], array $passes = []): CmsEventFormInput
    {
        return new CmsEventFormInput(
            eventTypeId: $event->event_type_id,
            title: $event->title,
            description: trim((string) ($event->description ?? '')),
            heroImage: trim((string) ($event->hero_image ?? '')),
            promoVideoUrl: trim((string) ($event->promo_video_url ?? '')),
            promoVideoThumbnail: trim((string) ($event->promo_video_thumbnail ?? '')),
            sessions: $sessions,
            passes: $passes,
        );
    }

    // Maps the typed CMS event input into the stored event model.
    public function mapEvent(CmsEventFormInput $input, int $createdBy, ?Event $existingEvent, array $mediaPaths): Event
    {
        $description = CmsTextSanitizer::sanitize($input->description);

        return new Event(
            id: $existingEvent?->id,
            event_type_id: (int) $input->eventTypeId,
            title: $input->title,
            slug: $input->derivedSlug(),
            description: $description !== '' ? $description : null,
            hero_image: $mediaPaths['heroImage'] !== '' ? $mediaPaths['heroImage'] : null,
            created_by: $createdBy,
            created_at: $existingEvent?->created_at,
            promo_video_url: $mediaPaths['promoVideoUrl'] !== '' ? $mediaPaths['promoVideoUrl'] : null,
            promo_video_thumbnail: $mediaPaths['promoVideoThumbnail'] !== '' ? $mediaPaths['promoVideoThumbnail'] : null,
            eventTypeName: $existingEvent?->eventTypeName,
        );
    }
}

