<?php

namespace App\Services\Admin\History;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Admin\History\HistoryDetailPageInput;
use App\Models\Admin\History\HistoryDetailPageState;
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

final class HistoryDetailPageService implements IHistoryDetailPageService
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

    // Get: Loads one History detail page state. //
    public function getState(int $eventId): HistoryDetailPageState
    {
        [$event, $page, $sections] = $this->loadDetailContext($eventId);
        return new HistoryDetailPageState($eventId, $event->title, (string) $page->slug, $this->mapStoredSectionsToInput($sections));
    }

    // Post: Updates one History detail page state. //
    public function update(int $eventId, array $post, array $files): HistoryDetailPageState
    {
        [,, $sections] = $this->loadDetailContext($eventId);
        $stored = $this->mapStoredSectionsToInput($sections);
        $this->persistDetailSections($sections, $this->mapPostToInput($post, $files, $stored));
        return $this->getState($eventId);
    }

    // Loads the History event, page, and fixed section map. //
    private function loadDetailContext(int $eventId): array
    {
        $event = $this->loadEventOrFail($eventId);
        $page = $this->loadDetailPageOrFail($eventId);
        return [$event, $page, $this->loadRequiredSectionsByType((int) $page->id)];
    }

    // Loads one History event or fails. //
    private function loadEventOrFail(int $eventId): Event
    {
        $event = $this->events->findEventById($eventId);
        if ($event !== null) {
            return $event;
        }
        throw new NotFoundException('The selected History event could not be found.');
    }

    // Loads one linked History detail page or fails. //
    private function loadDetailPageOrFail(int $eventId): Page
    {
        $page = $this->pages->findPageByEventId($eventId);
        if ($page !== null && $page->pageDefinitionCode === 'detail-history-event') {
            return $page;
        }
        throw new ConflictException('The selected History event is missing its fixed detail page.');
    }

    // Loads the fixed History detail sections by type. //
    private function loadRequiredSectionsByType(int $pageId): array
    {
        $map = [];
        foreach ($this->sections->findPageSectionsByPageId($pageId) as $section) {
            $map[$section->sectionType] = $section;
        }
        foreach (['history_detail_hero', 'history_detail_explore', 'history_detail_significance', 'history_detail_relevance', 'history_detail_location'] as $type) {
            if (!isset($map[$type])) {
                throw new ConflictException('The History detail page is missing the ' . $type . ' section.');
            }
        }
        return $map;
    }

    // Maps the stored History sections into the typed admin input. //
    private function mapStoredSectionsToInput(array $sections): HistoryDetailPageInput
    {
        $hero = $this->payload($sections['history_detail_hero']->content);
        $explore = $this->payload($sections['history_detail_explore']->content);
        $significance = $this->payload($sections['history_detail_significance']->content);
        $relevance = $this->payload($sections['history_detail_relevance']->content);
        $location = $this->payload($sections['history_detail_location']->content);
        return new HistoryDetailPageInput(trim((string) $sections['history_detail_hero']->title), trim((string) ($hero['title_line1'] ?? '')), trim((string) ($hero['title_line2'] ?? '')), trim((string) $sections['history_detail_hero']->imageUrl), null, trim((string) $sections['history_detail_hero']->buttonText), trim((string) $sections['history_detail_hero']->buttonUrl), trim((string) $sections['history_detail_explore']->title), trim((string) $sections['history_detail_explore']->labelText), trim((string) ($explore['image'] ?? '')), null, trim((string) ($explore['image_caption'] ?? '')), trim((string) ($explore['body'] ?? '')), trim((string) $sections['history_detail_significance']->title), trim((string) ($significance['image'] ?? '')), null, trim((string) ($significance['image_caption'] ?? '')), trim((string) ($significance['body'] ?? '')), trim((string) $sections['history_detail_relevance']->title), trim((string) ($relevance['image'] ?? '')), null, trim((string) ($relevance['image_caption'] ?? '')), trim((string) ($relevance['body'] ?? '')), trim((string) $sections['history_detail_location']->title), trim((string) ($location['body'] ?? '')), trim((string) ($location['lat'] ?? '')), trim((string) ($location['lng'] ?? '')), trim((string) ($location['zoom'] ?? '')));
    }

    // Maps the posted History detail form into typed admin input. //
    private function mapPostToInput(array $post, array $files, HistoryDetailPageInput $stored): HistoryDetailPageInput
    {
        return new HistoryDetailPageInput(trim((string) ($post['hero_title'] ?? '')), trim((string) ($post['hero_line_one'] ?? '')), trim((string) ($post['hero_line_two'] ?? '')), $stored->heroImageUrl, $this->uploads->mapUpload($files, 'hero_image_upload'), trim((string) ($post['hero_button_text'] ?? '')), trim((string) ($post['hero_button_url'] ?? '')), trim((string) ($post['explore_title'] ?? '')), trim((string) ($post['explore_badge'] ?? '')), $stored->exploreImageUrl, $this->uploads->mapUpload($files, 'explore_image_upload'), trim((string) ($post['explore_image_caption'] ?? '')), trim((string) ($post['explore_body'] ?? '')), trim((string) ($post['significance_title'] ?? '')), $stored->significanceImageUrl, $this->uploads->mapUpload($files, 'significance_image_upload'), trim((string) ($post['significance_image_caption'] ?? '')), trim((string) ($post['significance_body'] ?? '')), trim((string) ($post['relevance_title'] ?? '')), $stored->relevanceImageUrl, $this->uploads->mapUpload($files, 'relevance_image_upload'), trim((string) ($post['relevance_image_caption'] ?? '')), trim((string) ($post['relevance_body'] ?? '')), trim((string) ($post['location_title'] ?? '')), trim((string) ($post['location_body'] ?? '')), trim((string) ($post['location_lat'] ?? '')), trim((string) ($post['location_lng'] ?? '')), trim((string) ($post['location_zoom'] ?? '')));
    }

    // Saves the typed History detail input onto the fixed section rows. //
    private function persistDetailSections(array $sections, HistoryDetailPageInput $input): void
    {
        $this->saveHero($sections['history_detail_hero'], $input);
        $this->saveBodySection($sections['history_detail_explore'], $input->exploreTitle, $input->exploreBadge, $input->exploreImageUrl, $input->exploreImageUpload, $input->exploreImageCaption, $input->exploreBody);
        $this->saveBodySection($sections['history_detail_significance'], $input->significanceTitle, '', $input->significanceImageUrl, $input->significanceImageUpload, $input->significanceImageCaption, $input->significanceBody);
        $this->saveBodySection($sections['history_detail_relevance'], $input->relevanceTitle, '', $input->relevanceImageUrl, $input->relevanceImageUpload, $input->relevanceImageCaption, $input->relevanceBody);
        $this->saveLocation($sections['history_detail_location'], $input);
    }

    // Saves the History hero section. //
    private function saveHero(PageSection $section, HistoryDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->heroTitle);
        $section->image_url = $this->storePath($input->heroImageUrl, $input->heroImageUpload);
        $section->button_text = $this->nullIfBlank($input->heroButtonText);
        $section->button_url = $this->nullIfBlank($input->heroButtonUrl);
        $section->content = $this->json(['title_line1' => $input->heroLineOne, 'title_line2' => $input->heroLineTwo]);
        $this->sections->update($section);
    }

    // Saves one History body-image section. //
    private function saveBodySection(PageSection $section, string $title, string $badge, string $image, mixed $upload, string $caption, string $body): void
    {
        $section->title = $this->nullIfBlank($title);
        $section->label_text = $this->nullIfBlank($badge);
        $section->content = $this->json(['image' => $this->storePath($image, $upload), 'image_caption' => $caption, 'body' => $body]);
        $this->sections->update($section);
    }

    // Saves the History location section. //
    private function saveLocation(PageSection $section, HistoryDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->locationTitle);
        $section->content = $this->json(['body' => $input->locationBody, 'lat' => $this->toFloatOrZero($input->locationLat), 'lng' => $this->toFloatOrZero($input->locationLng), 'zoom' => $this->toZoomOrDefault($input->locationZoom)]);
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

    // Stores one uploaded History detail image path safely. //
    private function storePath(string $value, mixed $file): ?string
    {
        if ($file?->isUploaded() === true) {
            return $this->uploads->storeUploadedFile($file);
        }
        return $this->nullIfBlank($value);
    }

    // Converts one form value into a nullable value. //
    private function nullIfBlank(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }

    // Converts one coordinate string into a float. //
    private function toFloatOrZero(string $value): float
    {
        return is_numeric($value) ? (float) $value : 0.0;
    }

    // Converts one zoom string into an int. //
    private function toZoomOrDefault(string $value): int
    {
        return is_numeric($value) ? (int) $value : 19;
    }
}
