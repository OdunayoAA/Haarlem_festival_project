<?php

namespace App\Services\Cms\Event;

use App\Models\Cms\CmsEventFormErrors;
use App\Models\Cms\CmsEventFormInput;
use App\Services\Event\IEventService;
use App\Repositories\EventType\IEventTypeRepository;

final class CmsEventValidationMapper
{
    public function __construct(
        private IEventService $eventService,
        private IEventTypeRepository $eventTypeRepository,
        private CmsEventMediaMapper $mediaMapper,
    ) {}

    // Validates the typed CMS event form input with the event media mapper and shared DB rules.
    public function validate(CmsEventFormInput $input, ?int $eventId = null): CmsEventFormErrors
    {
        $eventTypeError = '';
        $titleError = '';
        $heroImageError = $this->mediaMapper->validateImageUpload($input->heroImageUpload, 'hero image');
        $promoVideoError = $this->mediaMapper->validateVideoUpload($input->promoVideoUpload, 'promo video');
        $promoThumbnailError = $this->mediaMapper->validateImageUpload($input->promoVideoThumbnailUpload, 'promo video thumbnail');

        if ($input->eventTypeId === null) {
            $eventTypeError = 'Please choose the event type for this event.';
        } elseif ($this->eventTypeRepository->findById($input->eventTypeId) === null) {
            $eventTypeError = 'The selected event type could not be found.';
        }

        if ($input->title === '') {
            $titleError = 'Please enter the event title.';
        } elseif ($input->derivedSlug() === '') {
            $titleError = 'The event title must contain letters or numbers so the slug can be generated.';
        } else {
            $existingEvent = $this->eventService->findBySlug($input->derivedSlug());
            if ($existingEvent !== null && $existingEvent->id !== $eventId) {
                $titleError = 'An event with this title already exists. Please choose a different title.';
            }
        }

        return new CmsEventFormErrors(
            eventTypeId: $eventTypeError,
            title: $titleError,
            heroImage: $heroImageError,
            promoVideoUrl: $promoVideoError,
            promoVideoThumbnail: $promoThumbnailError,
        );
    }
}