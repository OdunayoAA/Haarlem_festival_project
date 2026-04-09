<?php

namespace App\Services\Admin\Yummy;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\Admin\Yummy\YummyDetailPageInput;
use App\Models\Admin\Yummy\YummyDetailPageState;
use App\Models\Database\Event\Event;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;
use App\Repositories\Event\EventRepository;
use App\Repositories\Event\IEventRepository;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class YummyDetailPageService implements IYummyDetailPageService
{
    public static function createDefault(): self
    {
        return new self(new EventRepository(), new PageRepository(), new PageSectionRepository());
    }

    public function __construct(
        private IEventRepository $events,
        private IPageRepository $pages,
        private IPageSectionRepository $sections,
    ) {}

    // Get: Loads one Yummy detail page state. //
    public function getState(int $eventId): YummyDetailPageState
    {
        [$event, $page, $sections] = $this->loadDetailContext($eventId);
        return new YummyDetailPageState($eventId, $event->title, (string) $page->slug, $this->mapStoredSectionsToInput($sections));
    }

    // Post: Updates one Yummy detail page state. //
    public function update(int $eventId, array $post): YummyDetailPageState
    {
        [,, $sections] = $this->loadDetailContext($eventId);
        $this->persistDetailSections($sections, $this->mapPostToInput($post));
        return $this->getState($eventId);
    }

    // Loads the Yummy event, page, and fixed section map. //
    private function loadDetailContext(int $eventId): array
    {
        $event = $this->loadEventOrFail($eventId);
        $page = $this->loadDetailPageOrFail($eventId);
        return [$event, $page, $this->loadRequiredSectionsByType((int) $page->id)];
    }

    // Loads one Yummy event or fails. //
    private function loadEventOrFail(int $eventId): Event
    {
        $event = $this->events->findEventById($eventId);
        if ($event !== null) {
            return $event;
        }
        throw new NotFoundException('The selected Yummy event could not be found.');
    }

    // Loads one linked Yummy detail page or fails. //
    private function loadDetailPageOrFail(int $eventId): Page
    {
        $page = $this->pages->findPageByEventId($eventId);
        if ($page !== null && $page->pageDefinitionCode === 'detail-yummy-event') {
            return $page;
        }
        throw new ConflictException('The selected Yummy event is missing its fixed detail page.');
    }

    // Loads the fixed Yummy detail sections by type. //
    private function loadRequiredSectionsByType(int $pageId): array
    {
        $map = [];
        foreach ($this->sections->findPageSectionsByPageId($pageId) as $section) {
            $map[$section->sectionType] = $section;
        }
        foreach (['hero', 'about_us', 'sessions_timing', 'pricing', 'chef', 'gallery', 'reservation'] as $type) {
            if (!isset($map[$type])) {
                throw new ConflictException('The Yummy detail page is missing the ' . $type . ' section.');
            }
        }
        return $map;
    }

    // Maps the stored Yummy sections into the typed admin input. //
    private function mapStoredSectionsToInput(array $sections): YummyDetailPageInput
    {
        $sessions = $this->payload($sections['sessions_timing']->content);
        $chef = $this->payload($sections['chef']->content);
        return new YummyDetailPageInput(trim((string) $sections['hero']->labelText), trim((string) $sections['hero']->buttonText), trim((string) $sections['hero']->buttonUrl), trim((string) $sections['about_us']->title), trim((string) $sections['about_us']->labelText), trim((string) $sections['about_us']->content), trim((string) $sections['sessions_timing']->title), trim((string) ($sessions['body'] ?? '')), trim((string) ($sessions['availabilityLabel'] ?? '')), trim((string) ($sessions['emptyStateLabel'] ?? '')), trim((string) ($sessions['sessionPrefix'] ?? '')), trim((string) $sections['pricing']->title), trim((string) $sections['pricing']->content), trim((string) $sections['chef']->title), trim((string) ($chef['body'] ?? '')), trim((string) $sections['chef']->imageUrl), trim((string) ($chef['arcText'] ?? '')), trim((string) $sections['gallery']->title), trim((string) $sections['gallery']->content), trim((string) $sections['reservation']->title), trim((string) $sections['reservation']->content), trim((string) $sections['reservation']->buttonText), trim((string) $sections['reservation']->subtitle), trim((string) $sections['reservation']->labelText));
    }

    // Maps the posted Yummy detail form into typed admin input. //
    private function mapPostToInput(array $post): YummyDetailPageInput
    {
        return new YummyDetailPageInput(trim((string) ($post['hero_eyebrow'] ?? '')), trim((string) ($post['hero_button_text'] ?? '')), trim((string) ($post['hero_button_url'] ?? '')), trim((string) ($post['about_title'] ?? '')), trim((string) ($post['about_badge'] ?? '')), trim((string) ($post['about_body'] ?? '')), trim((string) ($post['sessions_title'] ?? '')), trim((string) ($post['sessions_body'] ?? '')), trim((string) ($post['availability_label'] ?? '')), trim((string) ($post['empty_state_label'] ?? '')), trim((string) ($post['session_prefix'] ?? '')), trim((string) ($post['pricing_title'] ?? '')), trim((string) ($post['pricing_body'] ?? '')), trim((string) ($post['chef_title'] ?? '')), trim((string) ($post['chef_body'] ?? '')), trim((string) ($post['chef_image_url'] ?? '')), trim((string) ($post['chef_arc_text'] ?? '')), trim((string) ($post['gallery_title'] ?? '')), trim((string) ($post['gallery_empty_text'] ?? '')), trim((string) ($post['reservation_title'] ?? '')), trim((string) ($post['reservation_body'] ?? '')), trim((string) ($post['reservation_button_text'] ?? '')), trim((string) ($post['reservation_modal_title'] ?? '')), trim((string) ($post['reservation_modal_subtitle'] ?? '')));
    }

    // Saves the typed Yummy detail input onto the fixed section rows. //
    private function persistDetailSections(array $sections, YummyDetailPageInput $input): void
    {
        $this->saveHero($sections['hero'], $input);
        $this->saveText($sections['about_us'], $input->aboutTitle, $input->aboutBody, '', '', '', $input->aboutBadge);
        $this->saveSessions($sections['sessions_timing'], $input);
        $this->saveText($sections['pricing'], $input->pricingTitle, $input->pricingBody, '', '', '', '');
        $this->saveChef($sections['chef'], $input);
        $this->saveText($sections['gallery'], $input->galleryTitle, $input->galleryEmptyText, '', '', '', '');
        $this->saveText($sections['reservation'], $input->reservationTitle, $input->reservationBody, $input->reservationButtonText, '', $input->reservationModalTitle, $input->reservationModalSubtitle);
    }

    // Saves the Yummy hero section. //
    private function saveHero(PageSection $section, YummyDetailPageInput $input): void
    {
        $section->label_text = $this->nullIfBlank($input->heroEyebrow);
        $section->button_text = $this->nullIfBlank($input->heroButtonText);
        $section->button_url = $this->nullIfBlank($input->heroButtonUrl);
        $this->sections->update($section);
    }

    // Saves one plain Yummy text section. //
    private function saveText(PageSection $section, string $title, string $content, string $buttonText, string $buttonUrl, string $subtitle, string $label): void
    {
        $section->title = $this->nullIfBlank($title);
        $section->content = $this->nullIfBlank($content);
        $section->button_text = $this->nullIfBlank($buttonText);
        $section->button_url = $this->nullIfBlank($buttonUrl);
        $section->subtitle = $this->nullIfBlank($subtitle);
        $section->label_text = $this->nullIfBlank($label);
        $this->sections->update($section);
    }

    // Saves the Yummy sessions section. //
    private function saveSessions(PageSection $section, YummyDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->sessionsTitle);
        $section->content = $this->json(['body' => $input->sessionsBody, 'availabilityLabel' => $input->availabilityLabel, 'emptyStateLabel' => $input->emptyStateLabel, 'sessionPrefix' => $input->sessionPrefix]);
        $this->sections->update($section);
    }

    // Saves the Yummy chef section. //
    private function saveChef(PageSection $section, YummyDetailPageInput $input): void
    {
        $section->title = $this->nullIfBlank($input->chefTitle);
        $section->image_url = $this->nullIfBlank($input->chefImageUrl);
        $section->content = $this->json(['body' => $input->chefBody, 'arcText' => $input->chefArcText]);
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
}
