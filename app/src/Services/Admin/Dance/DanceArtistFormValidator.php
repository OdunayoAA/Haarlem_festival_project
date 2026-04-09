<?php

namespace App\Services\Admin\Dance;

use App\Enum\ArtistType;
use App\Models\Admin\Artist\AdminArtistFormErrors;
use App\Models\Admin\Artist\AdminArtistFormInput;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;

final class DanceArtistFormValidator
{
    public static function createDefault(): self
    {
        return new self(new ArtistRepository(), new EventRepository(), new PageRepository());
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IEventRepository $eventRepository,
        private IPageRepository $pageRepository,
    ) {}

    // Validates one new dance artist form state. //
    public function validate(AdminArtistFormInput $input, ?int $artistId = null): AdminArtistFormErrors
    {
        return new AdminArtistFormErrors(name: $this->nameError($input, $artistId), type: $this->typeError($input->type), image: $this->imageError($input->imageUpload));
    }

    // Resolves the artist name and slug validation message. //
    private function nameError(AdminArtistFormInput $input, ?int $artistId): string
    {
        if ($input->name === '') {
            return 'Please enter the artist name.';
        }

        if ($input->derivedSlug() === '') {
            return 'The artist name must contain letters or numbers so the slug can be generated.';
        }

        return $this->slugError($input->derivedSlug(), $artistId);
    }

    // Resolves one slug collision message for the artist save action. //
    private function slugError(string $slug, ?int $artistId): string
    {
        $artist = $this->artistRepository->findBySlug($slug);

        if ($artist !== null && $artist->id !== $artistId) {
            return 'An artist with this name already exists. Please choose a different name.';
        }

        if ($this->eventRepository->findEventBySlug($slug) !== null) {
            return 'This artist name generates a slug already used by an event. Please choose a different name.';
        }

        $page = $this->pageRepository->findPageBySlug($slug);

        if ($page !== null && $page->pageDefinitionCode !== 'detail-dance-artist') {
            return 'This artist name generates a slug already used by another page. Please choose a different name.';
        }

        return '';
    }

    // Resolves the artist type validation message. //
    private function typeError(string $type): string
    {
        $allowed = [ArtistType::DJ->value, ArtistType::Artist->value, ArtistType::Band->value, ArtistType::Collective->value];

        if ($type === '') {
            return 'Please choose the artist type.';
        }

        return in_array($type, $allowed, true) ? '' : 'Please choose a dance-related artist type.';
    }

    // Validates one uploaded artist image. //
    private function imageError(AdminUploadedFile $file): string
    {
        if (!$file->isUploaded()) {
            return '';
        }

        return in_array($file->type, ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml'], true)
            ? ''
            : 'Please upload a valid artist image file.';
    }
}

