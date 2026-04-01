<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Repositories\Page\IPageRepository;
use App\Services\Artist\IArtistService;
use App\Services\Event\IEventService;

final class CmsArtistValidationMapper
{
    public function __construct(
        private IArtistService $artistService,
        private IEventService $eventService,
        private IPageRepository $pageRepository,
        private CmsArtistUploadMapper $uploadMapper,
    ) {}

    // Validates the typed CMS artist form input with the upload mapper and shared artist DB rules.
    public function validate(CmsArtistFormInput $input, ?int $artistId = null): CmsArtistFormErrors
    {
        $nameError = '';
        $typeError = '';
        $imageError = $this->uploadMapper->validateImageUpload($input->imageUpload, 'artist image');

        if ($input->name === '') {
            $nameError = 'Please enter the artist name.';
        } elseif ($input->derivedSlug() === '') {
            $nameError = 'The artist name must contain letters or numbers so the slug can be generated.';
        } else {
            $slug = $input->derivedSlug();
            $existingArtist = $this->artistService->findBySlug($slug);

            if ($existingArtist !== null && $existingArtist->id !== $artistId) {
                $nameError = 'An artist with this name already exists. Please choose a different name.';
            } elseif ($this->eventService->findBySlug($slug) !== null) {
                $nameError = 'This artist name generates a slug already used by an event. Please choose a different name.';
            } else {
                $existingPage = $this->pageRepository->findBySlug($slug);

                if (
                    $existingPage !== null
                    && ($existingArtist === null || $existingArtist->id !== $artistId || $existingPage->pageDefinitionCode !== 'detail-dance-artist')
                ) {
                    $nameError = 'This artist name generates a slug already used by another page. Please choose a different name.';
                }
            }
        }

        $allowedTypes = [
            ArtistType::DJ->value,
            ArtistType::Artist->value,
            ArtistType::Band->value,
            ArtistType::Collective->value,
        ];

        if ($input->type === '') {
            $typeError = 'Please choose the artist type.';
        } elseif (!in_array($input->type, $allowedTypes, true)) {
            $typeError = 'Please choose a dance-related artist type.';
        }

        return new CmsArtistFormErrors(
            name: $nameError,
            type: $typeError,
            image: $imageError,
        );
    }
}
