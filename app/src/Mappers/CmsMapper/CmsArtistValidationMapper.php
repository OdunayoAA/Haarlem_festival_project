<?php

namespace App\Mappers\CmsMapper;

use App\Enum\ArtistType;
use App\Models\Artist;
use App\Models\Cms\CmsArtistFormErrors;
use App\Models\Cms\CmsArtistFormInput;
use App\Services\Artist\IArtistService;

final class CmsArtistValidationMapper
{
    public function __construct(
        private IArtistService $artistService,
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
            $existingArtist = $this->artistService->findBySlug($input->derivedSlug());
            if ($existingArtist !== null && $existingArtist->id !== $artistId) {
                $nameError = 'An artist with this name already exists. Please choose a different name.';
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
