<?php

namespace App\Services\Admin\Jazz;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Jazz\JazzDetailPageInput;
use App\Models\Admin\Jazz\JazzDetailPageState;
use App\Models\Database\Event\Event;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;
use App\Services\Admin\Support\AdminUploadStorage;

final class JazzDetailPageService implements IJazzDetailPageService
{
    public static function createDefault(): self
    {
        return new self(new EventRepository(), new PageRepository(), new PageSectionRepository(), new AdminUploadStorage());
    }

    public function __construct(
        private IEventRepository $events,
        private IPageRepository $pages,
        private IPageSectionRepository $sections,
        private AdminUploadStorage $uploads,
    ) {}

    // Get: Loads one Jazz detail page state. //
    public function getState(int $eventId): JazzDetailPageState
    {
        [$event, $page, $sections] = $this->loadDetailContext($eventId);
        return new JazzDetailPageState($eventId, $event->title, (string) $page->slug, $this->mapStoredSectionsToInput($sections));
    }

    // Post: Updates one Jazz detail page state. //
    public function update(int $eventId, array $post, array $files): JazzDetailPageState
    {
        [,, $sections] = $this->loadDetailContext($eventId);
        $this->persistDetailSections($sections, $this->mapPostToInput($post, $files, $this->mapStoredSectionsToInput($sections)));
        return $this->getState($eventId);
    }

    // Loads the Jazz event, page, and fixed section map. //
    private function loadDetailContext(int $eventId): array
    {
        $event = $this->loadEventOrFail($eventId);
        $page = $this->loadDetailPageOrFail($eventId);
        return [$event, $page, $this->loadRequiredSectionsByType((int) $page->id)];
    }

    // Loads one Jazz event or fails. //
    private function loadEventOrFail(int $eventId): Event
    {
        $event = $this->events->findEventById($eventId);
        if ($event !== null) {
            return $event;
        }
        throw new NotFoundException('The selected Jazz event could not be found.');
    }

    // Loads one linked Jazz detail page or fails. //
    private function loadDetailPageOrFail(int $eventId): Page
    {
        $page = $this->pages->findPageByEventId($eventId);
        if ($page !== null && $page->pageDefinitionCode === 'detail-jazz-event') {
            return $page;
        }
        throw new ConflictException('The selected Jazz event is missing its fixed detail page.');
    }

    // Loads the fixed Jazz detail sections by type. //
    private function loadRequiredSectionsByType(int $pageId): array
    {
        $map = [];
        foreach ($this->sections->findPageSectionsByPageId($pageId) as $section) {
            $map[$section->sectionType] = $section;
        }
        foreach (['event_hero', 'event_meta', 'event_description', 'albums_highlights', 'gallery'] as $type) {
            if (!isset($map[$type])) {
                throw new ConflictException('The Jazz detail page is missing the ' . $type . ' section.');
            }
        }
        return $map;
    }

    // Maps the stored Jazz sections into the typed admin input. //
    private function mapStoredSectionsToInput(array $sections): JazzDetailPageInput
    {
        $meta = $this->payload($sections['event_meta']->content);
        $albums = $this->payload($sections['albums_highlights']->content);
        return new JazzDetailPageInput(
            heroTitle: trim((string) $sections['event_hero']->title),
            heroBody: trim((string) $sections['event_hero']->content),
            heroButtonText: trim((string) $sections['event_hero']->buttonText),
            metaBody: trim((string) ($meta['body'] ?? '')),
            metaButtonText: trim((string) $sections['event_meta']->buttonText),
            metaButtonUrl: trim((string) $sections['event_meta']->buttonUrl),
            startsLabel: trim((string) ($meta['startsLabel'] ?? '')),
            endsLabel: trim((string) ($meta['endsLabel'] ?? '')),
            priceLabel: trim((string) ($meta['priceLabel'] ?? '')),
            locationLabel: trim((string) ($meta['locationLabel'] ?? '')),
            descriptionTitle: trim((string) $sections['event_description']->title),
            descriptionBody: trim((string) $sections['event_description']->content),
            albumsTitle: trim((string) $sections['albums_highlights']->title),
            albumsBody: trim((string) ($albums['body'] ?? '')),
            albumOneTitle: trim((string) ($albums['album_1_title'] ?? '')),
            albumOneReleaseDate: trim((string) ($albums['album_1_release_date'] ?? '')),
            albumOneDescription: trim((string) ($albums['album_1_description'] ?? '')),
            albumOneListenUrl: trim((string) ($albums['album_1_listen_url'] ?? '')),
            albumOneButtonText: trim((string) ($albums['album_1_button_text'] ?? '')),
            albumOneCoverImage: trim((string) ($albums['album_1_cover_image'] ?? '')),
            albumTwoTitle: trim((string) ($albums['album_2_title'] ?? '')),
            albumTwoReleaseDate: trim((string) ($albums['album_2_release_date'] ?? '')),
            albumTwoDescription: trim((string) ($albums['album_2_description'] ?? '')),
            albumTwoListenUrl: trim((string) ($albums['album_2_listen_url'] ?? '')),
            albumTwoButtonText: trim((string) ($albums['album_2_button_text'] ?? '')),
            albumTwoCoverImage: trim((string) ($albums['album_2_cover_image'] ?? '')),
            albumThreeTitle: trim((string) ($albums['album_3_title'] ?? '')),
            albumThreeReleaseDate: trim((string) ($albums['album_3_release_date'] ?? '')),
            albumThreeDescription: trim((string) ($albums['album_3_description'] ?? '')),
            albumThreeListenUrl: trim((string) ($albums['album_3_listen_url'] ?? '')),
            albumThreeButtonText: trim((string) ($albums['album_3_button_text'] ?? '')),
            albumThreeCoverImage: trim((string) ($albums['album_3_cover_image'] ?? '')),
            galleryTitle: trim((string) $sections['gallery']->title),
            galleryEmptyText: trim((string) $sections['gallery']->content),
        );
    }

    // Maps the posted Jazz detail form into typed admin input. //
    private function mapPostToInput(array $post, array $files, JazzDetailPageInput $fallback): JazzDetailPageInput
    {
        return new JazzDetailPageInput(
            heroTitle: trim((string) ($post['hero_title'] ?? '')),
            heroBody: trim((string) ($post['hero_body'] ?? '')),
            heroButtonText: trim((string) ($post['hero_button_text'] ?? '')),
            metaBody: trim((string) ($post['meta_body'] ?? '')),
            metaButtonText: trim((string) ($post['meta_button_text'] ?? '')),
            metaButtonUrl: trim((string) ($post['meta_button_url'] ?? '')),
            startsLabel: trim((string) ($post['starts_label'] ?? '')),
            endsLabel: trim((string) ($post['ends_label'] ?? '')),
            priceLabel: trim((string) ($post['price_label'] ?? '')),
            locationLabel: trim((string) ($post['location_label'] ?? '')),
            descriptionTitle: trim((string) ($post['description_title'] ?? '')),
            descriptionBody: trim((string) ($post['description_body'] ?? '')),
            albumsTitle: trim((string) ($post['albums_title'] ?? '')),
            albumsBody: trim((string) ($post['albums_body'] ?? '')),
            albumOneTitle: trim((string) ($post['album_1_title'] ?? '')),
            albumOneReleaseDate: trim((string) ($post['album_1_release_date'] ?? '')),
            albumOneDescription: trim((string) ($post['album_1_description'] ?? '')),
            albumOneListenUrl: trim((string) ($post['album_1_listen_url'] ?? '')),
            albumOneButtonText: trim((string) ($post['album_1_button_text'] ?? '')),
            albumOneCoverImage: trim((string) ($post['album_1_cover_image'] ?? $fallback->albumOneCoverImage)),
            albumOneCoverUpload: $this->uploads->mapUpload($files, 'album_1_cover_upload'),
            albumTwoTitle: trim((string) ($post['album_2_title'] ?? '')),
            albumTwoReleaseDate: trim((string) ($post['album_2_release_date'] ?? '')),
            albumTwoDescription: trim((string) ($post['album_2_description'] ?? '')),
            albumTwoListenUrl: trim((string) ($post['album_2_listen_url'] ?? '')),
            albumTwoButtonText: trim((string) ($post['album_2_button_text'] ?? '')),
            albumTwoCoverImage: trim((string) ($post['album_2_cover_image'] ?? $fallback->albumTwoCoverImage)),
            albumTwoCoverUpload: $this->uploads->mapUpload($files, 'album_2_cover_upload'),
            albumThreeTitle: trim((string) ($post['album_3_title'] ?? '')),
            albumThreeReleaseDate: trim((string) ($post['album_3_release_date'] ?? '')),
            albumThreeDescription: trim((string) ($post['album_3_description'] ?? '')),
            albumThreeListenUrl: trim((string) ($post['album_3_listen_url'] ?? '')),
            albumThreeButtonText: trim((string) ($post['album_3_button_text'] ?? '')),
            albumThreeCoverImage: trim((string) ($post['album_3_cover_image'] ?? $fallback->albumThreeCoverImage)),
            albumThreeCoverUpload: $this->uploads->mapUpload($files, 'album_3_cover_upload'),
            galleryTitle: trim((string) ($post['gallery_title'] ?? '')),
            galleryEmptyText: trim((string) ($post['gallery_empty_text'] ?? '')),
        );
    }

    // Saves the typed Jazz detail input onto the fixed section rows. //
    private function persistDetailSections(array $sections, JazzDetailPageInput $input): void
    {
        $this->saveHero($sections['event_hero'], $input);
        $this->saveMeta($sections['event_meta'], $input);
        $this->saveDescription($sections['event_description'], $input);
        $this->saveAlbums($sections['albums_highlights'], $input);
        $this->saveGallery($sections['gallery'], $input);
    }

    // Saves the Jazz hero section. //
    private function saveHero(PageSection $section, JazzDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->heroTitle);
        $section->content = $this->nullIfBlank($input->heroBody);
        $section->button_text = $this->nullIfBlank($input->heroButtonText);
        $this->sections->update($section);
    }

    // Saves the Jazz meta section. //
    private function saveMeta(PageSection $section, JazzDetailPageInput $input): void
    {
        $section->button_text = $this->nullIfBlank($input->metaButtonText);
        $section->button_url = $this->nullIfBlank($input->metaButtonUrl);
        $section->content = $this->json(['body' => $input->metaBody, 'startsLabel' => $input->startsLabel, 'endsLabel' => $input->endsLabel, 'priceLabel' => $input->priceLabel, 'locationLabel' => $input->locationLabel]);
        $this->sections->update($section);
    }

    // Saves the Jazz description section. //
    private function saveDescription(PageSection $section, JazzDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->descriptionTitle);
        $section->content = $this->nullIfBlank($input->descriptionBody);
        $this->sections->update($section);
    }

    // Saves the Jazz albums section. //
    private function saveAlbums(PageSection $section, JazzDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->albumsTitle);
        $section->content = $this->json([
            'body' => $input->albumsBody,
            'album_1_title' => $input->albumOneTitle,
            'album_1_release_date' => $input->albumOneReleaseDate,
            'album_1_description' => $input->albumOneDescription,
            'album_1_listen_url' => $input->albumOneListenUrl,
            'album_1_button_text' => $input->albumOneButtonText,
            'album_1_cover_image' => $this->storePath($input->albumOneCoverImage, $input->albumOneCoverUpload),
            'album_2_title' => $input->albumTwoTitle,
            'album_2_release_date' => $input->albumTwoReleaseDate,
            'album_2_description' => $input->albumTwoDescription,
            'album_2_listen_url' => $input->albumTwoListenUrl,
            'album_2_button_text' => $input->albumTwoButtonText,
            'album_2_cover_image' => $this->storePath($input->albumTwoCoverImage, $input->albumTwoCoverUpload),
            'album_3_title' => $input->albumThreeTitle,
            'album_3_release_date' => $input->albumThreeReleaseDate,
            'album_3_description' => $input->albumThreeDescription,
            'album_3_listen_url' => $input->albumThreeListenUrl,
            'album_3_button_text' => $input->albumThreeButtonText,
            'album_3_cover_image' => $this->storePath($input->albumThreeCoverImage, $input->albumThreeCoverUpload),
        ]);
        $this->sections->update($section);
    }

    // Saves the Jazz gallery section. //
    private function saveGallery(PageSection $section, JazzDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->galleryTitle);
        $section->content = $this->nullIfBlank($input->galleryEmptyText);
        $this->sections->update($section);
    }

    // Decodes one stored payload into an array. //
    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    // Encodes one payload array for storage. //
    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    // Converts one form value into a nullable value. //
    private function nullIfBlank(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }

    // Stores one uploaded album cover path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullIfBlank($value);
    }
}
