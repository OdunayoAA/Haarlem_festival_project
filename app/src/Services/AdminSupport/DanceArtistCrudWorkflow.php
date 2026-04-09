<?php

namespace App\Services\AdminSupport;

use App\Models\AdminArtist\AdminArtistAlbumInput;
use App\Models\AdminArtist\AdminArtistFormErrors;
use App\Models\AdminArtist\AdminArtistFormInput;
use App\Models\AdminArtist\AdminArtistFormState;
use App\Models\AdminArtist\AdminArtistMediaInput;
use App\Models\AdminArtist\AdminArtistStatInput;
use App\Models\AdminArtist\AdminArtistSummary;
use App\Models\AdminContent\AdminUploadedFile;
use App\Models\Artist;
use App\Models\ArtistAlbum;
use App\Models\Dance\ArtistMedia;
use App\Models\Dance\ArtistStat;
use App\Repositories\Artist\ArtistMediaRepository;
use App\Repositories\Artist\ArtistRepository;
use App\Repositories\Artist\IArtistMediaRepository;
use App\Repositories\Artist\IArtistRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\AdminSupport\PublicAssetPath;
use App\Services\AdminSupport\DanceArtistFormValidator;
use App\Services\AdminSupport\DanceArtistMediaCatalog;
use App\Services\AdminSupport\DanceArtistPageStore;

final class DanceArtistCrudWorkflow
{
    public static function createDefault(): self
    {
        return new self(
            new ArtistRepository(),
            new ArtistMediaRepository(),
            new PageRepository(),
            new PageSectionRepository(),
            DanceArtistFormValidator::createDefault(),
            new DanceArtistMediaCatalog(),
            DanceArtistPageStore::createDefault(),
        );
    }

    public function __construct(
        private IArtistRepository $artistRepository,
        private IArtistMediaRepository $artistMediaRepository,
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
        private DanceArtistFormValidator $validator,
        private DanceArtistMediaCatalog $mediaCatalog,
        private DanceArtistPageStore $pageStore,
    ) {}

    /**
     * @return AdminArtistSummary[]
     */
    // Loads the dance artists managed by the new Dance artist CMS. //
    public function getArtists(): array
    {
        $artists = $this->artistRepository->findForDanceCms();
        return array_map(fn(Artist $artist): AdminArtistSummary => $this->summary($artist), $artists);
    }

    // Loads the empty create form state. //
    public function getCreateState(): AdminArtistFormState
    {
        return new AdminArtistFormState(null, $this->blankInput(), new AdminArtistFormErrors(), $this->artistTypes());
    }

    // Loads one stored artist into the edit form state. //
    public function getEditState(int $artistId): AdminArtistFormState
    {
        $artist = $this->requireArtist($artistId);
        return new AdminArtistFormState($artistId, $this->mapInput($artist), new AdminArtistFormErrors(), $this->artistTypes());
    }

    // Builds the submitted create form state. //
    public function getSubmittedCreateState(array $post, array $files): AdminArtistFormState
    {
        return $this->submittedState(null, null, $post, $files);
    }

    // Builds the submitted edit form state. //
    public function getSubmittedEditState(int $artistId, array $post, array $files): AdminArtistFormState
    {
        return $this->submittedState($artistId, $this->requireArtist($artistId), $post, $files);
    }

    // Stores one new dance artist and its linked fixed page. //
    public function create(AdminArtistFormState $state, int $userId): int
    {
        $input = $this->storeUploads($state->input, $this->blankInput());
        $artistId = $this->artistRepository->create($this->artistModel(null, $input));
        $artist = $this->requireArtist($artistId);
        $this->artistRepository->replaceAlbumsForArtist($artistId, $this->albums($input));
        $this->artistRepository->replaceStatsForArtist($artistId, $this->stats($input));
        $this->artistMediaRepository->replaceForArtist($artistId, $this->media($artistId, $input));
        $this->pageStore->ensure($artist, $userId);
        return $artistId;
    }

    // Updates one stored dance artist and its linked fixed page. //
    public function update(AdminArtistFormState $state): bool
    {
        $artist = $this->requireArtist((int) $state->id);
        $input = $this->storeUploads($state->input, $this->mapInput($artist));
        $saved = $this->artistRepository->update($this->artistModel((int) $artist->id, $input));
        $this->artistRepository->replaceAlbumsForArtist((int) $artist->id, $this->albums($input));
        $this->artistRepository->replaceStatsForArtist((int) $artist->id, $this->stats($input));
        $this->artistMediaRepository->replaceForArtist((int) $artist->id, $this->media((int) $artist->id, $input));
        $this->pageStore->ensure($this->requireArtist((int) $artist->id), 0, (string) ($artist->slug ?? ''));
        return $saved;
    }

    // Deletes one stored dance artist and its linked fixed page. //
    public function delete(int $artistId): void
    {
        $artist = $this->requireArtist($artistId);
        $this->pageStore->delete($artist);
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

    /**
     * @return string[]
     */
    // Loads the dance artist type choices. //
    private function artistTypes(): array
    {
        return ['DJ', 'Artist', 'Band', 'Collective'];
    }

    // Builds the submitted form state from one request. //
    private function submittedState(?int $artistId, ?Artist $artist, array $post, array $files): AdminArtistFormState
    {
        $fallback = $artist === null ? $this->blankInput() : $this->mapInput($artist);
        $input = $this->requestInput($post, $files, $fallback);
        $errors = $this->validator->validate($input, $artistId);
        return new AdminArtistFormState($artistId, $input, $errors, $this->artistTypes());
    }

    // Builds the empty artist input. //
    private function blankInput(): AdminArtistFormInput
    {
        return new AdminArtistFormInput(name: '', type: '', imageUrl: '', mediaSlots: $this->mediaCatalog->defaults(), albums: $this->blankAlbums(), stats: $this->blankStats());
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

        return $this->mediaCatalog->defaults($values);
    }

    /**
     * @param ArtistAlbum[] $albums
     * @return AdminArtistAlbumInput[]
     */
    // Maps the stored artist albums into the fixed album cards. //
    private function mapAlbums(array $albums): array
    {
        $items = array_map(static fn(ArtistAlbum $album): AdminArtistAlbumInput => new AdminArtistAlbumInput($album->title, (string) ($album->description ?? ''), (string) ($album->listenUrl ?? ''), (string) ($album->buttonText ?? ''), PublicAssetPath::resolve((string) ($album->coverImage ?? ''))), $albums);
        while (count($items) < 3) { $items[] = new AdminArtistAlbumInput('', '', '', '', ''); }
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
        while (count($items) < 3) { $items[] = new AdminArtistStatInput(0, '', '', '', count($items) + 1); }
        return array_slice($items, 0, 3);
    }

    // Maps one submitted request into the new typed artist input. //
    private function requestInput(array $post, array $files, AdminArtistFormInput $fallback): AdminArtistFormInput
    {
        return new AdminArtistFormInput(
            name: trim((string) ($post['name'] ?? '')),
            type: trim((string) ($post['type'] ?? '')),
            imageUrl: trim((string) ($post['current_image_url'] ?? $fallback->imageUrl)),
            imageUpload: $this->upload($files, 'image_upload'),
            mediaSlots: $this->requestMedia($post, $files, $fallback->mediaSlots),
            albums: $this->requestAlbums($post, $files, $fallback->albums),
            stats: $this->requestStats($post),
        );
    }

    /**
     * @param AdminArtistMediaInput[] $fallback
     * @return AdminArtistMediaInput[]
     */
    // Maps the submitted media slot rows into typed media inputs. //
    private function requestMedia(array $post, array $files, array $fallback): array
    {
        $current = (array) ($post['media_slot_current'] ?? []);
        $defaults = $this->mediaCatalog->defaults();
        $items = [];

        foreach ($defaults as $index => $slot) {
            $items[] = new AdminArtistMediaInput($slot->imageType, $slot->label, $slot->helpText, trim((string) ($current[$slot->imageType] ?? $fallback[$index]->currentValue ?? '')), $this->nestedUpload($files, 'media_slot_upload', $slot->imageType));
        }

        return $items;
    }

    /**
     * @param AdminArtistAlbumInput[] $fallback
     * @return AdminArtistAlbumInput[]
     */
    // Maps the submitted album cards into typed album inputs. //
    private function requestAlbums(array $post, array $files, array $fallback): array
    {
        $rows = (array) ($post['albums'] ?? []);
        $items = [];

        foreach (array_values($fallback) as $index => $album) {
            $row = (array) ($rows[$index] ?? []);
            $items[] = new AdminArtistAlbumInput(trim((string) ($row['title'] ?? '')), trim((string) ($row['description'] ?? '')), trim((string) ($row['listen_url'] ?? '')), trim((string) ($row['button_text'] ?? '')), trim((string) ($row['current_cover_image'] ?? $album->coverImage)), $this->nestedUpload($files, 'albums', (string) $index, 'cover_image_upload'));
        }

        return $items;
    }

    /**
     * @return AdminArtistStatInput[]
     */
    // Maps the submitted stat cards into typed stat inputs. //
    private function requestStats(array $post): array
    {
        $items = [];

        foreach ((array) ($post['stats'] ?? []) as $index => $row) {
            $items[] = new AdminArtistStatInput((int) ($row['id'] ?? 0), trim((string) ($row['stat_key'] ?? '')), trim((string) ($row['stat_value'] ?? '')), trim((string) ($row['stat_label'] ?? '')), (int) ($row['sort_order'] ?? ($index + 1)));
        }

        return $items === [] ? $this->blankStats() : $items;
    }

    // Maps the validated input back into the stored artist model. //
    private function artistModel(?int $artistId, AdminArtistFormInput $input): Artist
    {
        return new Artist(id: $artistId, name: $input->name, type: $input->type !== '' ? $input->type : null, slug: $input->derivedSlug() !== '' ? $input->derivedSlug() : null, imageUrl: $input->imageUrl !== '' ? $input->imageUrl : null);
    }

    // Stores the uploaded files and returns the persisted artist input. //
    private function storeUploads(AdminArtistFormInput $input, AdminArtistFormInput $fallback): AdminArtistFormInput
    {
        $media = array_map(fn(AdminArtistMediaInput $slot): AdminArtistMediaInput => new AdminArtistMediaInput($slot->imageType, $slot->label, $slot->helpText, $slot->upload->isUploaded() ? $this->storeFile($slot->upload) : $slot->currentValue, $slot->upload), $input->mediaSlots);
        $albums = array_map(fn(AdminArtistAlbumInput $album): AdminArtistAlbumInput => new AdminArtistAlbumInput($album->title, $album->description, $album->listenUrl, $album->buttonText, $album->coverUpload->isUploaded() ? $this->storeFile($album->coverUpload) : $album->coverImage, $album->coverUpload), $input->albums);
        return new AdminArtistFormInput(name: $input->name, type: $input->type, imageUrl: $input->imageUpload->isUploaded() ? $this->storeFile($input->imageUpload) : $fallback->imageUrl, imageUpload: $input->imageUpload, mediaSlots: $media, albums: $albums, stats: $input->stats);
    }

    /**
     * @param AdminArtistFormInput $input
     * @return ArtistAlbum[]
     */
    // Maps the fixed album inputs into stored album models. //
    private function albums(AdminArtistFormInput $input): array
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
    private function stats(AdminArtistFormInput $input): array
    {
        return array_values(array_filter(array_map(static fn(AdminArtistStatInput $item): ArtistStat => new ArtistStat($item->id, 0, $item->statKey, $item->statValue, $item->statLabel, $item->sortOrder), $input->stats), static fn(ArtistStat $item): bool => trim($item->statValue) !== '' || trim($item->statLabel) !== ''));
    }

    /**
     * @return ArtistMedia[]
     */
    // Maps the fixed media slots into stored artist media rows. //
    private function media(int $artistId, AdminArtistFormInput $input): array
    {
        $items = [];

        foreach ($input->mediaSlots as $slot) {
            if ($slot->currentValue === '') {
                continue;
            }

            [$type, $sort] = $this->mediaType($slot->imageType);
            $items[] = new ArtistMedia(0, $artistId, $slot->currentValue, $type, $slot->label, $sort);
        }

        return $items;
    }

    /**
     * @return array{0:string,1:int}
     */
    // Resolves one fixed media slot key into the stored media type and order. //
    private function mediaType(string $imageType): array
    {
        if (preg_match('/^(top_song|top_album|gallery)_(\d+)$/', $imageType, $matches) === 1) {
            return [$matches[1], (int) $matches[2]];
        }

        return [$imageType, 1];
    }

    // Builds one artist summary row. //
    private function summary(Artist $artist): AdminArtistSummary
    {
        $page = $artist->slug !== null ? $this->pageRepository->findDanceArtistDetailBySlug($artist->slug) : null;
        $count = $page?->id === null ? 0 : count($this->pageSectionRepository->findByPageId($page->id));
        return new AdminArtistSummary($artist, count($this->artistRepository->findSessionIdsByArtistId((int) ($artist->id ?? 0))), $page?->id, $count);
    }

    /**
     * @return AdminArtistAlbumInput[]
     */
    // Builds the blank fixed album cards. //
    private function blankAlbums(): array
    {
        return [new AdminArtistAlbumInput('', '', '', '', ''), new AdminArtistAlbumInput('', '', '', '', ''), new AdminArtistAlbumInput('', '', '', '', '')];
    }

    /**
     * @return AdminArtistStatInput[]
     */
    // Builds the blank fixed stat cards. //
    private function blankStats(): array
    {
        return [new AdminArtistStatInput(0, '', '', '', 1), new AdminArtistStatInput(0, '', '', '', 2), new AdminArtistStatInput(0, '', '', '', 3)];
    }

    // Builds one typed uploaded file from a normal file input. //
    private function upload(array $files, string $field): AdminUploadedFile
    {
        return new AdminUploadedFile((string) ($files[$field]['name'] ?? ''), (string) ($files[$field]['type'] ?? ''), (string) ($files[$field]['tmp_name'] ?? ''), (int) ($files[$field]['error'] ?? UPLOAD_ERR_NO_FILE), (int) ($files[$field]['size'] ?? 0));
    }

    // Builds one typed uploaded file from a nested file input. //
    private function nestedUpload(array $files, string $field, string $key, string $leaf = ''): AdminUploadedFile
    {
        $name = $leaf === '' ? ($files[$field]['name'][$key] ?? '') : ($files[$field]['name'][$key][$leaf] ?? '');
        $type = $leaf === '' ? ($files[$field]['type'][$key] ?? '') : ($files[$field]['type'][$key][$leaf] ?? '');
        $tmp = $leaf === '' ? ($files[$field]['tmp_name'][$key] ?? '') : ($files[$field]['tmp_name'][$key][$leaf] ?? '');
        $error = $leaf === '' ? ($files[$field]['error'][$key] ?? UPLOAD_ERR_NO_FILE) : ($files[$field]['error'][$key][$leaf] ?? UPLOAD_ERR_NO_FILE);
        $size = $leaf === '' ? ($files[$field]['size'][$key] ?? 0) : ($files[$field]['size'][$key][$leaf] ?? 0);
        return new AdminUploadedFile((string) $name, (string) $type, (string) $tmp, (int) $error, (int) $size);
    }

    // Stores one uploaded file in the public uploads folder. //
    private function storeFile(AdminUploadedFile $file): string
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
