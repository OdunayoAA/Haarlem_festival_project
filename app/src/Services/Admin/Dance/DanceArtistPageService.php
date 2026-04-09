<?php

namespace App\Services\Admin\Dance;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Admin\Content\EditablePageState;
use App\Models\Admin\Content\EditableSectionInput;
use App\Models\Database\Artist\Artist;
use App\Models\Database\Content\PageSection;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class DanceArtistPageService
{
    public static function createDefault(): self
    {
        return new self(new ArtistRepository(), new PageRepository(), new PageSectionRepository());
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Get: Loads one linked dance artist detail page and its stored sections. //
    public function getState(int $artistId): EditablePageState
    {
        $page = $this->loadRequiredArtistPage($artistId);

        return new EditablePageState($page, $this->loadSections((int) $page->id));
    }

    // Post: Updates the stored section rows for one linked dance artist detail page. //
    public function update(int $artistId, array $request, array $files): EditablePageState
    {
        $page = $this->loadRequiredArtistPage($artistId);
        $storedSections = $this->pageSectionRepository->findByPageId((int) $page->id);
        $submittedSections = $this->mapSubmittedSections($request['sections'] ?? [], $files['sections'] ?? null);
        $this->syncSubmittedSections($storedSections, $submittedSections);

        return $this->getState($artistId);
    }

    // Loads the linked artist row used by the detail editor. //
    public function requireArtist(int $artistId): Artist
    {
        $artist = $this->artistRepository->findById($artistId);

        if ($artist === null) {
            throw new NotFoundException('The selected artist could not be found.');
        }

        return $artist;
    }

    // Loads the linked dance artist detail page by artist slug. //
    private function loadRequiredArtistPage(int $artistId)
    {
        $artist = $this->requireArtist($artistId);
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;

        if ($page === null || $page->pageDefinitionCode !== 'detail-dance-artist') {
            throw new ConflictException('The selected artist is missing its fixed detail page.');
        }

        if ($page->title === null || trim($page->title) === '') {
            $page->title = $artist->name;
        }

        return $page;
    }

    // Loads the stored sections for one linked dance artist page. //
    private function loadSections(int $pageId): array
    {
        return array_map(
            static fn(PageSection $section): EditableSectionInput => EditableSectionInput::fromSection($section),
            $this->pageSectionRepository->findByPageId($pageId),
        );
    }

    /**
     * @return EditableSectionInput[]
     */
    // Maps the submitted linked-page rows into typed editor rows. //
    private function mapSubmittedSections(mixed $sections, mixed $uploads): array
    {
        if (!is_array($sections)) {
            throw new ValidationException('The submitted page content is invalid.');
        }

        $items = [];

        foreach ($sections as $index => $section) {
            if (!is_array($section)) {
                continue;
            }

            $items[] = EditableSectionInput::fromRequest($section, $this->nestedUpload($uploads, (string) $index));
        }

        return $items;
    }

    // Extracts one nested image upload from the linked-page form. //
    private function nestedUpload(mixed $uploads, string $index): AdminUploadedFile
    {
        if (!is_array($uploads)) {
            return new AdminUploadedFile();
        }

        return new AdminUploadedFile(
            name: (string) ($uploads['name'][$index]['image_file'] ?? ''),
            type: (string) ($uploads['type'][$index]['image_file'] ?? ''),
            temporaryPath: (string) ($uploads['tmp_name'][$index]['image_file'] ?? ''),
            error: (int) ($uploads['error'][$index]['image_file'] ?? UPLOAD_ERR_NO_FILE),
            size: (int) ($uploads['size'][$index]['image_file'] ?? 0),
        );
    }

    /**
     * @param PageSection[] $storedSections
     * @param EditableSectionInput[] $submittedSections
     */
    // Saves the submitted rows back onto the stored linked detail-page rows. //
    private function syncSubmittedSections(array $storedSections, array $submittedSections): void
    {
        if (count($storedSections) !== count($submittedSections)) {
            throw new ConflictException('The fixed section set changed. Please refresh and try again.');
        }

        foreach ($storedSections as $index => $storedSection) {
            $this->applySectionInput($storedSection, $submittedSections[$index]);
        }
    }

    // Saves one submitted row onto one stored linked detail-page row. //
    private function applySectionInput(PageSection $storedSection, EditableSectionInput $input): void
    {
        $this->guardSectionIdentity($storedSection, $input);
        $storedSection->title = $this->nullableText($input->title);
        $storedSection->content = $this->nullableText($input->content);
        $storedSection->image_url = $this->storedImageUrl($input);
        $storedSection->button_text = $this->nullableText($input->buttonText);
        $storedSection->button_url = $this->nullableText($input->buttonUrl);
        $storedSection->subtitle = $this->nullableText($input->subtitle);
        $storedSection->label_text = $this->nullableText($input->labelText);
        $storedSection->sort_order = $input->sortOrder;
        $this->pageSectionRepository->update($storedSection);
    }

    // Guards one posted section so the linked detail structure cannot drift. //
    private function guardSectionIdentity(PageSection $storedSection, EditableSectionInput $input): void
    {
        if ((int) ($storedSection->id ?? 0) !== $input->id || $storedSection->section_type !== $input->sectionType) {
            throw new ConflictException('The fixed section structure cannot be changed from the form.');
        }
    }

    // Resolves the final stored image path for one linked detail section. //
    private function storedImageUrl(EditableSectionInput $input): ?string
    {
        return $input->imageUpload->isUploaded()
            ? $this->moveUpload($input->imageUpload)
            : $this->nullableText($input->imageUrl);
    }

    // Stores one uploaded linked detail image in the public uploads folder. //
    private function moveUpload(AdminUploadedFile $file): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new ValidationException('Only JPG, PNG, GIF, WEBP, and SVG uploads are allowed.');
        }

        $targetDirectory = dirname(__DIR__, 3) . '/public/uploads';
        $targetFile = 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        $targetPath = $targetDirectory . '/' . $targetFile;

        if (!is_dir($targetDirectory) && !mkdir($targetDirectory, 0777, true) && !is_dir($targetDirectory)) {
            throw new ValidationException('The uploads folder could not be created.');
        }

        if (!move_uploaded_file($file->temporaryPath, $targetPath)) {
            throw new ValidationException('The uploaded image could not be saved.');
        }

        return '/uploads/' . $targetFile;
    }

    // Converts one form value into a nullable stored column value. //
    private function nullableText(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
