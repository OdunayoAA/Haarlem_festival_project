<?php

namespace App\Services;

use App\Dto\Homepage\HomepageData;
use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\HomepageRepository;
use App\Repositories\IHomepageRepository;

final class HomepageService implements IHomepageService
{
    // Create the default HomepageService instance with the concrete HomepageRepository dependency.
    public static function createDefault(): self
    {
        return new self(new HomepageRepository());
    }

    // Initialize the service with the homepage repository used for read and write operations.
    public function __construct(private IHomepageRepository $homepageRepository) {}

    // Load homepage page metadata with safe error handling.
    public function getPage(): Page
    {
        try {
            $page = $this->homepageRepository->findHomepagePage();
            if ($page === null || $page->id === null || $page->id <= 0) {
                throw new \Exception('Homepage not found');
            }

            return $page;
        } catch (\Exception $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load homepage');
        }
    }

    /** @return PageSection[] */
    // Load homepage section rows with safe error handling.
    public function getSections(): array
    {
        try {
            $page = $this->getPage();
            return $this->homepageRepository->findHomepageSections((int)$page->id);
        } catch (\Exception $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load homepage sections');
        }
    }

    // Update homepage content from one typed payload.
    public function update(HomepageData $data): void
    {
        try {
            $days = (int)($data->stats['days'] ?? 0);
            $eventCount = (int)($data->stats['eventCount'] ?? 0);

            if ($days < 1) {
                throw new \Exception('Stats days must be at least 1');
            }

            if ($eventCount < 1) {
                throw new \Exception('Stats event count must be at least 1');
            }

            $page = $this->getPage();
            $sections = $this->fromData($data, (int)$page->id);
            $this->homepageRepository->savePageSections((int)$page->id, $sections);
        } catch (\Exception $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to update homepage content');
        }
    }

    // Map typed homepage DTO data into persisted section rows.
    private function fromData(HomepageData $data, int $pageId): array
    {
        return [
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'hero',
                title: (string)($data->hero['title'] ?? ''),
                content: $this->encodePayload([
                    'kicker' => (string)($data->hero['kicker'] ?? ''),
                    'subtitle' => (string)($data->hero['subtitle'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->hero['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'stats',
                title: (string)($data->stats['venueCountLabel'] ?? ''),
                content: $this->encodePayload([
                    'days' => (int)($data->stats['days'] ?? 0),
                    'eventCount' => (int)($data->stats['eventCount'] ?? 0),
                    'imageLeftPath' => (string)($data->stats['imageLeftPath'] ?? ''),
                    'imageRightPath' => (string)($data->stats['imageRightPath'] ?? ''),
                ]),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'about',
                title: (string)($data->about['title'] ?? ''),
                content: $this->encodePayload([
                    'kicker' => (string)($data->about['kicker'] ?? ''),
                    'bodyHtml' => (string)($data->about['bodyHtml'] ?? ''),
                ]),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'explore',
                title: (string)($data->explore['title'] ?? ''),
                content: $this->encodePayload([
                    'kicker' => (string)($data->explore['kicker'] ?? ''),
                    'bodyHtml' => (string)($data->explore['bodyHtml'] ?? ''),
                    'buttonLabel' => (string)($data->explore['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->explore['buttonHref'] ?? ''),
                ]),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'explore_tile_a',
                title: (string)($data->exploreTiles['a']['mode'] ?? ''),
                content: $this->toNullableString($data->exploreTiles['a']['text'] ?? null),
                imageUrl: $this->toNullableString($data->exploreTiles['a']['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'explore_tile_b',
                title: (string)($data->exploreTiles['b']['mode'] ?? ''),
                content: $this->toNullableString($data->exploreTiles['b']['text'] ?? null),
                imageUrl: $this->toNullableString($data->exploreTiles['b']['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'explore_tile_c',
                title: (string)($data->exploreTiles['c']['mode'] ?? ''),
                content: $this->toNullableString($data->exploreTiles['c']['text'] ?? null),
                imageUrl: $this->toNullableString($data->exploreTiles['c']['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'explore_tile_d',
                title: (string)($data->exploreTiles['d']['mode'] ?? ''),
                content: $this->toNullableString($data->exploreTiles['d']['text'] ?? null),
                imageUrl: $this->toNullableString($data->exploreTiles['d']['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'history',
                title: (string)($data->history['title'] ?? ''),
                content: $this->encodePayload([
                    'kicker' => (string)($data->history['kicker'] ?? ''),
                    'bodyHtml' => (string)($data->history['bodyHtml'] ?? ''),
                    'buttonLabel' => (string)($data->history['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->history['buttonHref'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->history['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'stories',
                title: (string)($data->stories['title'] ?? ''),
                content: $this->encodePayload([
                    'kicker' => (string)($data->stories['kicker'] ?? ''),
                    'bodyHtml' => (string)($data->stories['bodyHtml'] ?? ''),
                    'buttonLabel' => (string)($data->stories['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->stories['buttonHref'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->stories['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'promo_jazz',
                title: (string)($data->promoJazz['title'] ?? ''),
                content: $this->encodePayload([
                    'tag' => (string)($data->promoJazz['tag'] ?? ''),
                    'body' => (string)($data->promoJazz['body'] ?? ''),
                    'buttonLabel' => (string)($data->promoJazz['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->promoJazz['buttonHref'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->promoJazz['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'promo_late',
                title: (string)($data->promoLate['title'] ?? ''),
                content: $this->encodePayload([
                    'tag' => (string)($data->promoLate['tag'] ?? ''),
                    'body' => (string)($data->promoLate['body'] ?? ''),
                    'buttonLabel' => (string)($data->promoLate['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->promoLate['buttonHref'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->promoLate['imagePath'] ?? null),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'food',
                title: (string)($data->food['title'] ?? ''),
                content: $this->encodePayload([
                    'bgWord' => (string)($data->food['bgWord'] ?? ''),
                    'subtitle' => (string)($data->food['subtitle'] ?? ''),
                    'bodyHtml' => (string)($data->food['bodyHtml'] ?? ''),
                    'buttonLabel' => (string)($data->food['buttonLabel'] ?? ''),
                    'buttonHref' => (string)($data->food['buttonHref'] ?? ''),
                    'imageLeftPath' => (string)($data->food['imageLeftPath'] ?? ''),
                    'imageRightPath' => (string)($data->food['imageRightPath'] ?? ''),
                ]),
            ),
            $this->buildSection(
                pageId: $pageId,
                sectionType: 'locations',
                title: (string)($data->locations['title'] ?? ''),
                content: $this->encodePayload([
                    'subtitle' => (string)($data->locations['subtitle'] ?? ''),
                    'filterTitle' => (string)($data->locations['filterTitle'] ?? ''),
                    'filterHelp' => (string)($data->locations['filterHelp'] ?? ''),
                    'filterShowAllLabel' => (string)($data->locations['filterShowAllLabel'] ?? ''),
                    'filterFoodLabel' => (string)($data->locations['filterFoodLabel'] ?? ''),
                    'filterMusicLabel' => (string)($data->locations['filterMusicLabel'] ?? ''),
                    'filterJazzLabel' => (string)($data->locations['filterJazzLabel'] ?? ''),
                    'filterStoryLabel' => (string)($data->locations['filterStoryLabel'] ?? ''),
                    'filterHistoryLabel' => (string)($data->locations['filterHistoryLabel'] ?? ''),
                    'filterDanceLabel' => (string)($data->locations['filterDanceLabel'] ?? ''),
                    'bodyHtml' => (string)($data->locations['bodyHtml'] ?? ''),
                ]),
                imageUrl: $this->toNullableString($data->locations['mapImagePath'] ?? null),
            ),
        ];
    }

    // Build one page section entity for persistence.
    private function buildSection(
        int $pageId,
        string $sectionType,
        ?string $title = null,
        ?string $content = null,
        ?string $imageUrl = null,
    ): PageSection {
        return new PageSection(
            id: null,
            page_id: $pageId,
            section_type: $sectionType,
            title: $title,
            content: $content,
            image_url: $imageUrl,
        );
    }

    // Encode a section payload into JSON text.
    private function encodePayload(array $payload): string
    {
        return (string)json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Normalize mixed value into nullable trimmed string.
    private function toNullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $text = trim((string)$value);
        return $text === '' ? null : $text;
    }
}
