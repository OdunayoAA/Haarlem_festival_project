<?php

namespace App\Services\Cms\Artist;

use App\Enum\ArtistType;
use App\Mappers\CmsMapper\ArtistUploadMapper;
use App\Models\Cms\ArtistFormErrors;
use App\Models\Cms\ArtistFormData;
use App\Repositories\Page\IPageRepository;
use App\Services\Artist\IArtistService;
use App\Services\Event\IEventService;

final class ArtistFormValidator implements IArtistFormValidator
{
    public function __construct(
        private IArtistService $artistService,
        private IEventService $eventService,
        private IPageRepository $pageRepository,
        private ArtistUploadMapper $uploadMapper,
    ) {}

    // Validates the artist form against the shared artist and page rules.
    public function validate(ArtistFormData $form, ?int $artistId = null): ArtistFormErrors
    {
        return new ArtistFormErrors(
            name: $this->nameError($form, $artistId),
            type: $this->typeError($form),
            image: $this->uploadMapper->validateImageUpload($form->imageUpload, 'artist image'),
        );
    }

    // Resolves the name and slug validation message for one artist form submit.
    private function nameError(ArtistFormData $form, ?int $artistId): string
    {
        if ($form->name === '') {
            return 'Please enter the artist name.';
        }

        if ($form->derivedSlug() === '') {
            return 'The artist name must contain letters or numbers so the slug can be generated.';
        }

        return $this->slugAvailabilityError($form->derivedSlug(), $artistId);
    }

    // Resolves the slug-collision validation message for one artist form submit.
    private function slugAvailabilityError(string $slug, ?int $artistId): string
    {
        $existingArtist = $this->artistService->findBySlug($slug);

        if ($existingArtist !== null && $existingArtist->id !== $artistId) {
            return 'An artist with this name already exists. Please choose a different name.';
        }

        if ($this->eventService->findBySlug($slug) !== null) {
            return 'This artist name generates a slug already used by an event. Please choose a different name.';
        }

        $existingPage = $this->pageRepository->findBySlug($slug);

        if (
            $existingPage !== null
            && ($existingArtist === null || $existingArtist->id !== $artistId || $existingPage->pageDefinitionCode !== 'detail-dance-artist')
        ) {
            return 'This artist name generates a slug already used by another page. Please choose a different name.';
        }

        return '';
    }

    // Resolves the artist-type validation message for one artist form submit.
    private function typeError(ArtistFormData $form): string
    {
        $allowedTypes = [
            ArtistType::DJ->value,
            ArtistType::Artist->value,
            ArtistType::Band->value,
            ArtistType::Collective->value,
        ];

        if ($form->type === '') {
            return 'Please choose the artist type.';
        }

        if (!in_array($form->type, $allowedTypes, true)) {
            return 'Please choose a dance-related artist type.';
        }

        return '';
    }
}

