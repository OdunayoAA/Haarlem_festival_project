<?php

namespace App\Services\Admin\Dance;

use App\Enum\EventType;
use App\Exceptions\ConflictException;
use App\Models\Admin\Artist\AdminArtistAlbumInput;
use App\Models\Admin\Artist\AdminArtistFormErrors;
use App\Models\Admin\Artist\AdminArtistFormInput;
use App\Models\Admin\Artist\AdminArtistFormState;
use App\Models\Admin\Artist\AdminArtistMediaInput;
use App\Models\Admin\Artist\AdminArtistStatInput;
use App\Models\Admin\Artist\AdminArtistSummary;
use App\Models\Admin\Content\AdminUploadedFile;
use App\Models\Database\Artist\Artist;
use App\Models\Database\Artist\ArtistAlbum;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Models\Public\Dance\ArtistMedia;
use App\Models\Public\Dance\ArtistStat;
use App\Repositories\Artist\ArtistMediaRepository;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistMediaRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\PublicAssetPath;

final class DanceArtistCrudService
{
    public static function createDefault(): self
    {
        return new self(
            new ArtistRepository(),
            new ArtistMediaRepository(),
            new PageRepository(),
            new PageSectionRepository(),
            DanceArtistFormValidator::createDefault(),
        );
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IArtistMediaRepository $artistMediaRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private DanceArtistFormValidator $validator,
    ) {}

    /**
     * @return AdminArtistSummary[]
     */
    // Loads the dance artists managed by the new Dance artist CMS. //
    public function getArtists(): array
    {
        $artists = $this->artistRepository->findForDanceCms();
        return array_map(fn(Artist $artist): AdminArtistSummary => $this->buildArtistSummary($artist), $artists);
    }

    // Loads the empty create form state. //
    public function getCreateState(): AdminArtistFormState
    {
        return new AdminArtistFormState(null, $this->buildEmptyInput(), new AdminArtistFormErrors(), $this->loadArtistTypes());
    }

    // Loads one stored artist into the edit form state. //
    public function getEditState(int $artistId): AdminArtistFormState
    {
        $artist = $this->requireArtist($artistId);
        return new AdminArtistFormState($artistId, $this->mapInput($artist), new AdminArtistFormErrors(), $this->loadArtistTypes());
    }

    // Builds the submitted create form state. //
    public function getSubmittedCreateState(array $post, array $files): AdminArtistFormState
    {
        return $this->buildSubmittedFormState(null, null, $post, $files);
    }

    // Builds the submitted edit form state. //
    public function getSubmittedEditState(int $artistId, array $post, array $files): AdminArtistFormState
    {
        return $this->buildSubmittedFormState($artistId, $this->requireArtist($artistId), $post, $files);
    }

    // Stores one new dance artist and its linked fixed page. //
    public function create(AdminArtistFormState $state, int $userId): int
    {
        $input = $this->storeUploadedAssets($state->input, $this->buildEmptyInput());
        $artistId = $this->artistRepository->create($this->toArtistModel(null, $input));
        $artist = $this->requireArtist($artistId);
        $this->artistRepository->replaceAlbumsForArtist($artistId, $this->mapAlbumsToModels($input));
        $this->artistRepository->replaceStatsForArtist($artistId, $this->mapStatsToModels($input));
        $this->artistMediaRepository->replaceForArtist($artistId, $this->mapMediaSlotsToModels($artistId, $input));
        $this->syncArtistPage($artist, $userId);
        return $artistId;
    }

    // Updates one stored dance artist and its linked fixed page. //
    public function update(AdminArtistFormState $state): bool
    {
        $artist = $this->requireArtist((int) $state->id);
        $input = $this->storeUploadedAssets($state->input, $this->mapInput($artist));
        $saved = $this->artistRepository->update($this->toArtistModel((int) $artist->id, $input));
        $this->artistRepository->replaceAlbumsForArtist((int) $artist->id, $this->mapAlbumsToModels($input));
        $this->artistRepository->replaceStatsForArtist((int) $artist->id, $this->mapStatsToModels($input));
        $this->artistMediaRepository->replaceForArtist((int) $artist->id, $this->mapMediaSlotsToModels((int) $artist->id, $input));
        $this->syncArtistPage($this->requireArtist((int) $artist->id), 0, (string) ($artist->slug ?? ''));
        return $saved;
    }

    // Deletes one stored dance artist and its linked fixed page. //
    public function delete(int $artistId): void
    {
        $artist = $this->requireArtist($artistId);
        $this->deleteArtistPage($artist);
        $this->artistRepository->delete($artistId);
    }

    // Loads one stored artist or fails with the admin-safe message. //
    public function requireArtist(int $artistId): Artist
    {
        $artist = $this->artistRepository->findById($artistId);

        if ($artist !== null) {
            return $artist;
        }

        throw new \App\Exceptions\NotFoundException('The selected dance artist could not be found.');
    }

    // Creates or updates the linked Dance artist detail page. //
    private function syncArtistPage(Artist $artist, int $userId, ?string $previousSlug = null): void
    {
        $page = $this->findArtistPage($artist, $previousSlug);
        $page === null ? $this->createArtistPage($artist, $userId) : $this->updateArtistPage($page, $artist, $userId);
    }

    // Deletes the linked Dance artist detail page. //
    private function deleteArtistPage(Artist $artist): void
    {
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;

        if ($page?->id === null) {
            return;
        }

        $this->pageSectionRepository->deleteByPageId($page->id);
        $this->pageRepository->delete($page->id);
    }

    // Loads the linked Dance artist detail page by current or previous slug. //
    private function findArtistPage(Artist $artist, ?string $previousSlug): ?Page
    {
        $page = $previousSlug !== null && $previousSlug !== '' ? $this->pageRepository->findDanceArtistDetailBySlug($previousSlug) : null;
        return $page ?? ($artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null);
    }

    // Creates the linked Dance artist detail page and sections. //
    private function createArtistPage(Artist $artist, int $userId): void
    {
        $page = new Page(page_definition_id: $this->loadArtistDefinitionId(), event_type_id: EventType::Dance->id(), title: $artist->name, slug: $artist->slug, created_by: $userId);
        $pageId = $this->pageRepository->create($page);
        $this->seedArtistSections($pageId);
    }

    // Updates the linked Dance artist detail page metadata. //
    private function updateArtistPage(Page $page, Artist $artist, int $userId): void
    {
        $page->page_definition_id = $this->loadArtistDefinitionId();
        $page->event_type_id = EventType::Dance->id();
        $page->title = $artist->name;
        $page->slug = $artist->slug;
        $page->created_by = $page->created_by > 0 ? $page->created_by : $userId;
        $this->pageRepository->update($page);
    }

    // Loads the fixed Dance artist detail page definition id. //
    private function loadArtistDefinitionId(): int
    {
        $definitionId = $this->pageRepository->findPageDefinitionIdByCode('detail-dance-artist');

        if ($definitionId !== null) {
            return $definitionId;
        }

        throw new ConflictException('The fixed Dance artist detail page definition is missing.');
    }

    // Seeds the fixed Dance artist detail page sections. //
    private function seedArtistSections(int $pageId): void
    {
        foreach ($this->artistSectionTypes() as $index => $type) {
            $this->pageSectionRepository->create(new PageSection(page_id: $pageId, section_type: $type, sort_order: $index + 1));
        }
    }

    /**
     * @return string[]
     */
    // Loads the fixed Dance artist detail section types. //
    private function artistSectionTypes(): array
    {
        return ['artist_hero', 'artist_tracks', 'artist_career', 'artist_schedule', 'artist_gallery', 'artist_platforms'];
    }

    /**
     * @return string[]
     */
    // Loads the dance artist type choices. //
    private function loadArtistTypes(): array
    {
        return ['DJ', 'Artist', 'Band', 'Collective'];
    }

    // Builds the submitted form state from one request. //
    private function buildSubmittedFormState(?int $artistId, ?Artist $artist, array $post, array $files): AdminArtistFormState
    {
        $fallback = $artist === null ? $this->buildEmptyInput() : $this->mapInput($artist);
        $input = $this->mapRequestToInput($post, $files, $fallback);
        $errors = $this->validator->validate($input, $artistId);
        return new AdminArtistFormState($artistId, $input, $errors, $this->loadArtistTypes());
    }

    // Builds the empty artist input. //
    private function buildEmptyInput(): AdminArtistFormInput
    {
        return new AdminArtistFormInput(name: '', type: '', imageUrl: '', mediaSlots: $this->defaultMediaSlots(), albums: $this->buildEmptyAlbumCards(), stats: $this->buildEmptyStatCards());
    }

    // Maps one stored artist into the new typed form input. //
    private function mapInput(Artist $artist): AdminArtistFormInput
    {
        $artistId = (int) ($artist->id ?? 0);
        $albums = $this->artistRepository->findAlbumsByArtistId($artistId);
        $media = $this->artistMediaRepository->findByArtistId($artistId);
        $stats = $this->artistRepository->findStatsByArtistId($artistId);
        return new AdminArtistFormInput(name: $artist->name, type: (string) ($artist->type ?? ''), imageUrl: (string) ($artist->imageUrl ?? ''), mediaSlots: $this->mapMediaSlots($media), albums: $this->mapAlbums($albums), stats: $this->mapStats($stats));
    }

    /**
     * @param ArtistMedia[] $media
     * @return AdminArtistMediaInput[]
     */
    // Maps the stored artist media rows into the fixed media slots. //
    private function mapMediaSlots(array $media): array
    {
        $values = [];

        foreach ($media as $item) {
            $key = in_array($item->mediaType, ['top_song', 'top_album', 'gallery'], true) ? $item->mediaType . '_' . $item->sortOrder : $item->mediaType;
            $values[$key] = (string) $item->fileName;
        }

        return $this->defaultMediaSlots($values);
    }

    /**
     * @param ArtistAlbum[] $albums
     * @return AdminArtistAlbumInput[]
     */
    // Maps the stored artist albums into the fixed album cards. //
    private function mapAlbums(array $albums): array
    {
        $items = array_map(static fn(ArtistAlbum $album): AdminArtistAlbumInput => new AdminArtistAlbumInput($album->title, (string) ($album->description ?? ''), (string) ($album->listenUrl ?? ''), (string) ($album->buttonText ?? ''), PublicAssetPath::resolve((string) ($album->coverImage ?? ''))), $albums);
        while (count($items) < 3) {
            $items[] = new AdminArtistAlbumInput('', '', '', '', '');
        }
        return array_slice($items, 0, 3);
    }

    /**
     * @param ArtistStat[] $stats
     * @return AdminArtistStatInput[]
     */
    // Maps the stored artist stats into the fixed stat cards. //
    private function mapStats(array $stats): array
    {
        $items = array_map(static fn(ArtistStat $stat): AdminArtistStatInput => new AdminArtistStatInput($stat->id, $stat->statKey, $stat->statValue, $stat->statLabel, $stat->sortOrder), $stats);
        while (count($items) < 3) {
            $items[] = new AdminArtistStatInput(0, '', '', '', count($items) + 1);
        }
        return array_slice($items, 0, 3);
    }

    // Maps one submitted request into the new typed artist input. //
    private function mapRequestToInput(array $post, array $files, AdminArtistFormInput $fallback): AdminArtistFormInput
    {
        return new AdminArtistFormInput(
            name: trim((string) ($post['name'] ?? '')),
            type: trim((string) ($post['type'] ?? '')),
            imageUrl: trim((string) ($post['current_image_url'] ?? $fallback->imageUrl)),
            imageUpload: $this->mapUploadFromRequest($files, 'image_upload'),
            mediaSlots: $this->mapRequestMediaSlots($post, $files, $fallback->mediaSlots),
            albums: $this->mapRequestAlbums($post, $files, $fallback->albums),
            stats: $this->mapRequestStats($post),
        );
    }

    /**
     * @param AdminArtistMediaInput[] $fallback
     * @return AdminArtistMediaInput[]
     */
    // Maps the submitted media slot rows into typed media inputs. //
    private function mapRequestMediaSlots(array $post, array $files, array $fallback): array
    {
        $current = (array) ($post['media_slot_current'] ?? []);
        $defaults = $this->defaultMediaSlots();
        $items = [];

        foreach ($defaults as $index => $slot) {
            $items[] = new AdminArtistMediaInput($slot->imageType, $slot->label, $slot->helpText, trim((string) ($current[$slot->imageType] ?? $fallback[$index]->currentValue ?? '')), $this->mapNestedUploadFromRequest($files, 'media_slot_upload', $slot->imageType));
        }

        return $items;
    }

    /**
     * @return AdminArtistMediaInput[]
     */
    // Loads the fixed dance artist media slots. //
    private function defaultMediaSlots(array $currentValues = []): array
    {
        return array_map(fn(array $slot): AdminArtistMediaInput => $this->newMediaSlot($slot, $currentValues), $this->mediaDefinitions());
    }

    // Builds one dance artist media slot. //
    private function newMediaSlot(array $slot, array $currentValues): AdminArtistMediaInput
    {
        return new AdminArtistMediaInput($slot['type'], $slot['label'], $slot['help'], trim((string) ($currentValues[$slot['type']] ?? '')));
    }

    /**
     * @return array<int, array{type:string,label:string,help:string}>
     */
    // Loads the fixed dance artist media definitions. //
    private function mediaDefinitions(): array
    {
        return [
            ['type' => 'hero', 'label' => 'Artist Hero Image', 'help' => 'Used by the main dance artist hero image.'],
            ['type' => 'top_song_1', 'label' => 'Top Song Cover 1', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_song_2', 'label' => 'Top Song Cover 2', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_song_3', 'label' => 'Top Song Cover 3', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_album_1', 'label' => 'Top Album Cover 1', 'help' => 'Used in the right hero collage.'],
            ['type' => 'top_album_2', 'label' => 'Top Album Cover 2', 'help' => 'Used in the right hero collage.'],
            ['type' => 'top_album_3', 'label' => 'Top Album Cover 3', 'help' => 'Used in the right hero collage.'],
            ['type' => 'career_bg', 'label' => 'Career Background Image', 'help' => 'Used behind the artist career stats.'],
            ['type' => 'career_image', 'label' => 'Career Portrait Image', 'help' => 'Used inside the career highlight section.'],
            ['type' => 'gallery_1', 'label' => 'Gallery Image 1', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_2', 'label' => 'Gallery Image 2', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_3', 'label' => 'Gallery Image 3', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_4', 'label' => 'Gallery Image 4', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_5', 'label' => 'Gallery Image 5', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_6', 'label' => 'Gallery Image 6', 'help' => 'Used in the dance artist gallery.'],
        ];
    }

    /**
     * @param AdminArtistAlbumInput[] $fallback
     * @return AdminArtistAlbumInput[]
     */
    // Maps the submitted album cards into typed album inputs. //
    private function mapRequestAlbums(array $post, array $files, array $fallback): array
    {
        $rows = (array) ($post['albums'] ?? []);
        $items = [];

        foreach (array_values($fallback) as $index => $album) {
            $row = (array) ($rows[$index] ?? []);
            $items[] = new AdminArtistAlbumInput(trim((string) ($row['title'] ?? '')), trim((string) ($row['description'] ?? '')), trim((string) ($row['listen_url'] ?? '')), trim((string) ($row['button_text'] ?? '')), trim((string) ($row['current_cover_image'] ?? $album->coverImage)), $this->mapNestedUploadFromRequest($files, 'albums', (string) $index, 'cover_image_upload'));
        }

        return $items;
    }

    /**
     * @return AdminArtistStatInput[]
     */
    // Maps the submitted stat cards into typed stat inputs. //
    private function mapRequestStats(array $post): array
    {
        $items = [];

        foreach ((array) ($post['stats'] ?? []) as $index => $row) {
            $items[] = new AdminArtistStatInput((int) ($row['id'] ?? 0), trim((string) ($row['stat_key'] ?? '')), trim((string) ($row['stat_value'] ?? '')), trim((string) ($row['stat_label'] ?? '')), (int) ($row['sort_order'] ?? ($index + 1)));
        }

        return $items === [] ? $this->buildEmptyStatCards() : $items;
    }

    // Maps the validated input back into the stored artist model. //
    private function toArtistModel(?int $artistId, AdminArtistFormInput $input): Artist
    {
        return new Artist(id: $artistId, name: $input->name, type: $input->type !== '' ? $input->type : null, slug: $input->derivedSlug() !== '' ? $input->derivedSlug() : null, imageUrl: $input->imageUrl !== '' ? $input->imageUrl : null);
    }

    // Stores the uploaded files and returns the persisted artist input. //
    private function storeUploadedAssets(AdminArtistFormInput $input, AdminArtistFormInput $fallback): AdminArtistFormInput
    {
        $media = array_map(fn(AdminArtistMediaInput $slot): AdminArtistMediaInput => new AdminArtistMediaInput($slot->imageType, $slot->label, $slot->helpText, $slot->upload->isUploaded() ? $this->storeUploadedFile($slot->upload) : $slot->currentValue, $slot->upload), $input->mediaSlots);
        $albums = array_map(fn(AdminArtistAlbumInput $album): AdminArtistAlbumInput => new AdminArtistAlbumInput($album->title, $album->description, $album->listenUrl, $album->buttonText, $album->coverUpload->isUploaded() ? $this->storeUploadedFile($album->coverUpload) : $album->coverImage, $album->coverUpload), $input->albums);
        return new AdminArtistFormInput(name: $input->name, type: $input->type, imageUrl: $input->imageUpload->isUploaded() ? $this->storeUploadedFile($input->imageUpload) : $fallback->imageUrl, imageUpload: $input->imageUpload, mediaSlots: $media, albums: $albums, stats: $input->stats);
    }

    /**
     * @param AdminArtistFormInput $input
     * @return ArtistAlbum[]
     */
    // Maps the fixed album inputs into stored album models. //
    private function mapAlbumsToModels(AdminArtistFormInput $input): array
    {
        $items = [];

        foreach ($input->albums as $index => $album) {
            if ($album->hasContent()) {
                $items[] = new ArtistAlbum(0, 0, $album->title, null, $album->description !== '' ? $album->description : null, $album->coverImage !== '' ? $album->coverImage : null, $album->listenUrl !== '' ? $album->listenUrl : null, $index + 1, $album->buttonText !== '' ? $album->buttonText : null, null);
            }
        }

        return $items;
    }

    /**
     * @return ArtistStat[]
     */
    // Maps the fixed stat inputs into stored stat models. //
    private function mapStatsToModels(AdminArtistFormInput $input): array
    {
        return array_values(array_filter(array_map(static fn(AdminArtistStatInput $item): ArtistStat => new ArtistStat($item->id, 0, $item->statKey, $item->statValue, $item->statLabel, $item->sortOrder), $input->stats), static fn(ArtistStat $item): bool => trim($item->statValue) !== '' || trim($item->statLabel) !== ''));
    }

    /**
     * @return ArtistMedia[]
     */
    // Maps the fixed media slots into stored artist media rows. //
    private function mapMediaSlotsToModels(int $artistId, AdminArtistFormInput $input): array
    {
        $items = [];

        foreach ($input->mediaSlots as $slot) {
            if ($slot->currentValue === '') {
                continue;
            }

            [$type, $sort] = $this->parseMediaTypeKey($slot->imageType);
            $items[] = new ArtistMedia(0, $artistId, $slot->currentValue, $type, $slot->label, $sort);
        }

        return $items;
    }

    /**
     * @return array{0:string,1:int}
     */
    // Resolves one fixed media slot key into the stored media type and order. //
    private function parseMediaTypeKey(string $imageType): array
    {
        if (preg_match('/^(top_song|top_album|gallery)_(\d+)$/', $imageType, $matches) === 1) {
            return [$matches[1], (int) $matches[2]];
        }

        return [$imageType, 1];
    }

    // Builds one artist summary row. //
    private function buildArtistSummary(Artist $artist): AdminArtistSummary
    {
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;
        $count = $page?->id === null ? 0 : count($this->pageSectionRepository->findByPageId($page->id));
        return new AdminArtistSummary($artist, count($this->artistRepository->findSessionIdsByArtistId((int) ($artist->id ?? 0))), $page?->id, $count);
    }

    /**
     * @return AdminArtistAlbumInput[]
     */
    // Builds the blank fixed album cards. //
    private function buildEmptyAlbumCards(): array
    {
        return [new AdminArtistAlbumInput('', '', '', '', ''), new AdminArtistAlbumInput('', '', '', '', ''), new AdminArtistAlbumInput('', '', '', '', '')];
    }

    /**
     * @return AdminArtistStatInput[]
     */
    // Builds the blank fixed stat cards. //
    private function buildEmptyStatCards(): array
    {
        return [new AdminArtistStatInput(0, '', '', '', 1), new AdminArtistStatInput(0, '', '', '', 2), new AdminArtistStatInput(0, '', '', '', 3)];
    }

    // Builds one typed uploaded file from a normal file input. //
    private function mapUploadFromRequest(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile((string) ($files[$field]['name'] ?? ''), (string) ($files[$field]['type'] ?? ''), (string) ($files[$field]['tmp_name'] ?? ''), (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), (int) ($files[$field]['size'] ?? 0));
    }

    // Builds one typed uploaded file from a nested file input. //
    private function mapNestedUploadFromRequest(array $files, string $field, string $key, string $leaf = ''): AdminUploadedFile
    {
        $name = $leaf === '' ? ($files[$field]['name'][$key] ?? '') : ($files[$field]['name'][$key][$leaf] ?? '');
        $type = $leaf === '' ? ($files[$field]['type'][$key] ?? '') : ($files[$field]['type'][$key][$leaf] ?? '');
        $tmp = $leaf === '' ? ($files[$field]['tmp_name'][$key] ?? '') : ($files[$field]['tmp_name'][$key][$leaf] ?? '');
        $error = $leaf === '' ? ($files[$field]['error'][$key] ?? UPLOAD_ERR_NO_FILE) : ($files[$field]['error'][$key][$leaf] ?? UPLOAD_ERR_NO_FILE);
        $size = $leaf === '' ? ($files[$field]['size'][$key] ?? 0) : ($files[$field]['size'][$key][$leaf] ?? 0);
        return new AdminUploadedFile((string) $name, (string) $type, (string) $tmp, (int) $error, (int) $size);
    }

    // Stores one uploaded file in the public uploads folder. //
    private function storeUploadedFile(AdminUploadedFile $file): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        $name = preg_replace('/[^a-z0-9]+/', '-', strtolower(pathinfo($file->name, PATHINFO_FILENAME))) ?? 'upload';
        $target = $name . '-' . date('YmdHis') . '-' . substr(md5(uniqid('', true)), 0, 12) . ($extension !== '' ? '.' . $extension : '');
        $targetDir = dirname(__DIR__, 3) . '/public/uploads';

        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            throw new \App\Exceptions\ConflictException('The uploads folder could not be created.');
        }

        if (!move_uploaded_file($file->temporaryPath, $targetDir . '/' . $target)) {
            throw new \App\Exceptions\ConflictException('The uploaded file could not be stored.');
        }

        return '/uploads/' . $target;
    }
}
