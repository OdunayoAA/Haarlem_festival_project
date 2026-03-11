<?php

namespace App\Services\Cms;

use App\Dto\Story\StoryCardData;
use App\Dto\Story\StoryDetailData;
use App\Dto\Story\StoryHomepageData;
use App\Models\PageSection;
use App\Repositories\Cms\IStoryCmsRepository;
use App\Repositories\Cms\StoryCmsRepository;
use App\Repositories\IStoryRepository;
use App\Repositories\StoryRepository;

final class StoryCmsService implements IStoryCmsService
{
    // Create default StoryCmsService with concrete repositories.
    public static function createDefault(): self
    {
        return new self(
            new StoryRepository(),
            new StoryCmsRepository(),
        );
    }

    // Inject Story read/write repository dependencies.
    public function __construct(
        private IStoryRepository $storyReadRepository,
        private IStoryCmsRepository $storyCmsRepository,
    ) {}

    // Save typed Story landing page models.
    public function updateHomepage(StoryHomepageData $data): void
    {
        try {
            $landingPage = $this->storyReadRepository->findLandingPage();
            if ($landingPage === null || $landingPage->id === null || $landingPage->id <= 0) {
                throw new \Exception('Story landing page not found');
            }

            $landingPage->title = trim($data->heroTitle);
            $landingPage->slug = 'stories';

            $this->storyCmsRepository->savePage($landingPage);

            $existingSections = $this->indexSectionsByType($this->storyReadRepository->findLandingSections((int)$landingPage->id));
            $cardsSection = $existingSections['story_cards'] ?? null;
            $cardsPayload = $this->decodePayload($cardsSection?->content);

            $sectionsToSave = [
                $this->upsertSection(
                    $existingSections,
                    (int)$landingPage->id,
                    'hero_banner',
                    trim($data->heroTitle),
                    $this->encodePayload([
                        'subtitle' => trim($data->heroSubtitle),
                        'eyebrow' => trim($data->heroEyebrow),
                        'subline' => trim($data->heroSubline),
                    ]),
                    $this->denormalizeImagePath($data->heroImage),
                ),
                $this->upsertSection(
                    $existingSections,
                    (int)$landingPage->id,
                    'about_section',
                    trim($data->aboutTitle),
                    $this->encodePayload([
                        'chipLabel' => trim($data->aboutChipLabel),
                        'paragraphOne' => trim($data->aboutParagraphOne),
                        'paragraphTwo' => trim($data->aboutParagraphTwo),
                        'mainImageCaption' => trim($data->aboutMainImageCaption),
                        'buttonLabel' => trim($data->aboutButtonLabel),
                        'buttonHref' => trim($data->aboutButtonHref),
                        'secondaryButtonLabel' => trim($data->aboutSecondaryButtonLabel),
                        'secondaryButtonHref' => trim($data->aboutSecondaryButtonHref),
                        'galleryImage1' => $this->denormalizeImagePath($data->aboutGalleryImage1),
                        'galleryImage2' => $this->denormalizeImagePath($data->aboutGalleryImage2),
                        'galleryImage3' => $this->denormalizeImagePath($data->aboutGalleryImage3),
                        'galleryImage4' => $this->denormalizeImagePath($data->aboutGalleryImage4),
                        'expectTitle' => trim($data->aboutExpectTitle),
                        'expectBody' => trim($data->aboutExpectBody),
                        'budgetTitle' => trim($data->aboutBudgetTitle),
                        'budgetBody' => trim($data->aboutBudgetBody),
                    ]),
                    $this->denormalizeImagePath($data->aboutImage),
                ),
                $this->upsertSection(
                    $existingSections,
                    (int)$landingPage->id,
                    'story_cards',
                    trim($data->cardsIntroTitle),
                    $this->encodePayload([
                        'introBody' => trim($data->cardsIntroBody),
                        'filtersLabel' => trim($data->highlightsFiltersLabel),
                        'filtersCsv' => trim($data->highlightsFiltersCsv),
                        'promoTitle' => trim($data->promoTitle),
                        'promoButtonLabel' => trim($data->promoButtonLabel),
                        'promoButtonHref' => trim($data->promoButtonHref),
                        'promoBody' => trim($data->promoBody),
                        'cards' => $cardsPayload['cards'] ?? [],
                    ]),
                    null,
                ),
            ];

            $this->storyCmsRepository->savePageSections((int)$landingPage->id, $sectionsToSave);
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to update Story homepage');
        }
    }

    /** @param StoryCardData[] $cards */
    // Save Story card rows inside the story_cards section payload.
    public function updateCards(array $cards): void
    {
        try {
            $landingPage = $this->storyReadRepository->findLandingPage();
            if ($landingPage === null || $landingPage->id === null || $landingPage->id <= 0) {
                throw new \Exception('Story landing page not found');
            }

            $existingSections = $this->indexSectionsByType($this->storyReadRepository->findLandingSections((int)$landingPage->id));
            $cardsSection = $existingSections['story_cards'] ?? null;
            $cardsPayload = $this->decodePayload($cardsSection?->content);

            $normalizedCards = [];
            foreach ($cards as $card) {
                if (!$card instanceof StoryCardData) {
                    continue;
                }

                $normalizedCards[] = [
                    'title' => trim($card->title),
                    'meta' => trim($card->meta),
                    'price' => trim($card->price),
                    'time' => trim($card->time),
                    'location' => trim($card->location),
                    'image' => $this->denormalizeImagePath($card->image),
                    'href' => trim($card->href),
                ];
            }

            $sectionToSave = $this->upsertSection(
                $existingSections,
                (int)$landingPage->id,
                'story_cards',
                trim((string)($cardsSection?->title ?? 'Story Highlights')),
                $this->encodePayload([
                    'introBody' => trim((string)($cardsPayload['introBody'] ?? '')),
                    'filtersLabel' => trim((string)($cardsPayload['filtersLabel'] ?? '')),
                    'filtersCsv' => trim((string)($cardsPayload['filtersCsv'] ?? '')),
                    'promoTitle' => trim((string)($cardsPayload['promoTitle'] ?? '')),
                    'promoButtonLabel' => trim((string)($cardsPayload['promoButtonLabel'] ?? '')),
                    'promoButtonHref' => trim((string)($cardsPayload['promoButtonHref'] ?? '')),
                    'promoBody' => trim((string)($cardsPayload['promoBody'] ?? '')),
                    'cards' => $normalizedCards,
                ]),
                null,
            );

            $this->storyCmsRepository->savePageSections((int)$landingPage->id, [$sectionToSave]);
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to update Story cards');
        }
    }

    // Save typed Story detail models for one event id.
    public function updateDetail(int $eventId, StoryDetailData $data): void
    {
        if ($eventId <= 0) {
            throw new \Exception('Invalid Story event id');
        }

        try {
            $event = $this->storyReadRepository->findEventById($eventId);
            if ($event === null || $event->id === null || $event->id <= 0) {
                throw new \Exception('Story event not found');
            }

            $event->title = trim($data->eventTitle);
            $event->description = trim($data->heroParagraphOne);

            $heroImage = $this->denormalizeImagePath($data->heroImage);
            if ($heroImage !== null && $heroImage !== '') {
                $event->hero_image = $heroImage;
            }

            $this->storyCmsRepository->saveEvent($event);

            $detailPage = $this->storyReadRepository->findDetailPageByEventId((int)$event->id);
            if ($detailPage === null || $detailPage->id === null || $detailPage->id <= 0) {
                throw new \Exception('Story detail page not found');
            }

            $detailPage->event_id = (int)$event->id;
            $detailPage->event_type_id = $event->event_type_id;
            $detailPage->title = $event->title;
            $detailPage->slug = 'stories-' . $event->slug;

            $this->storyCmsRepository->savePage($detailPage);

            $existingSections = $this->indexSectionsByType($this->storyReadRepository->findDetailSections((int)$detailPage->id));
            $sectionsToSave = [
                $this->upsertSection(
                    $existingSections,
                    (int)$detailPage->id,
                    'about_us',
                    trim($data->eventTitle),
                    $this->encodePayload([
                        'backLabel' => trim($data->backLabel),
                        'backHref' => trim($data->backHref),
                        'paragraphOne' => trim($data->heroParagraphOne),
                        'paragraphTwo' => trim($data->heroParagraphTwo),
                        'paragraphThree' => trim($data->heroParagraphThree),
                        'imageCaption' => trim($data->heroImageCaption),
                        'reserveLabel' => trim($data->reserveLabel),
                        'reserveHref' => trim($data->reserveHref),
                    ]),
                    $this->denormalizeImagePath($data->heroImage),
                ),
                $this->upsertSection(
                    $existingSections,
                    (int)$detailPage->id,
                    'pricing',
                    trim($data->leftInfoTitle),
                    $this->encodePayload([
                        'body' => trim($data->leftInfoBody),
                        'note' => trim($data->leftInfoNote),
                    ]),
                    null,
                ),
                $this->upsertSection(
                    $existingSections,
                    (int)$detailPage->id,
                    'sessions_timing',
                    trim($data->rightInfoTitle),
                    trim($data->rightInfoBody),
                    null,
                ),
                $this->upsertSection(
                    $existingSections,
                    (int)$detailPage->id,
                    'gallery',
                    trim($data->galleryTitle),
                    $this->encodePayload([
                        'highlightsTitle' => trim($data->highlightsTitle),
                        'highlightCards' => [
                            [
                                'title' => trim($data->highlightCard1Title),
                                'body' => trim($data->highlightCard1Body),
                                'image' => $this->denormalizeImagePath($data->highlightCard1Image),
                            ],
                            [
                                'title' => trim($data->highlightCard2Title),
                                'body' => trim($data->highlightCard2Body),
                                'image' => $this->denormalizeImagePath($data->highlightCard2Image),
                            ],
                            [
                                'title' => trim($data->highlightCard3Title),
                                'body' => trim($data->highlightCard3Body),
                                'image' => $this->denormalizeImagePath($data->highlightCard3Image),
                            ],
                        ],
                        'mediaLeftTitle' => trim($data->mediaLeftTitle),
                        'mediaLeftImage' => $this->denormalizeImagePath($data->mediaLeftImage),
                        'previewTitle' => trim($data->previewTitle),
                        'previewMeta' => trim($data->previewMeta),
                        'previewTipPrimary' => trim($data->previewTipPrimary),
                        'previewTipSecondary' => trim($data->previewTipSecondary),
                        'mediaRightTitle' => trim($data->mediaRightTitle),
                        'mediaRightImage' => $this->denormalizeImagePath($data->mediaRightImage),
                        'scheduleIntro' => trim($data->scheduleIntro),
                        'scheduleDay' => trim($data->scheduleDay),
                        'scheduleTime' => trim($data->scheduleTime),
                        'scheduleShow' => trim($data->scheduleShow),
                        'scheduleLang' => trim($data->scheduleLang),
                        'schedulePrice' => trim($data->schedulePrice),
                        'scheduleNote' => trim($data->scheduleNote),
                        'galleryImage1Caption' => trim($data->galleryImage1Caption),
                        'galleryImage2Caption' => trim($data->galleryImage2Caption),
                        'galleryImage3Caption' => trim($data->galleryImage3Caption),
                    ]),
                    null,
                ),
            ];

            $this->storyCmsRepository->savePageSections((int)$detailPage->id, $sectionsToSave);
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to update Story detail content');
        }
    }

    // Convert one public URL back to stored media file name/path.
    private function denormalizeImagePath(?string $value): ?string
    {
        $trimmed = trim((string)($value ?? ''));
        if ($trimmed === '') {
            return null;
        }

        if (str_starts_with($trimmed, '/assets/media/')) {
            return substr($trimmed, strlen('/assets/media/')) ?: null;
        }

        return $trimmed;
    }

    // Index page sections by section type.
    private function indexSectionsByType(array $sections): array
    {
        $indexed = [];
        foreach ($sections as $section) {
            if (!$section instanceof PageSection) {
                continue;
            }

            if (!isset($indexed[$section->section_type])) {
                $indexed[$section->section_type] = $section;
            }
        }

        return $indexed;
    }

    // Create or update one page section while preserving section id.
    private function upsertSection(
        array $existingSections,
        int $pageId,
        string $sectionType,
        string $title,
        string $content,
        ?string $imageUrl,
    ): PageSection {
        $existing = $existingSections[$sectionType] ?? null;

        return new PageSection(
            id: $existing?->id,
            page_id: $pageId,
            section_type: $sectionType,
            title: $title !== '' ? $title : null,
            content: $content !== '' ? $content : null,
            image_url: $imageUrl,
        );
    }

    // Encode one section payload to JSON for consistent storage.
    private function encodePayload(array $payload): string
    {
        return (string)json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    // Decode JSON payload stored in page_sections.content.
    private function decodePayload(?string $content): array
    {
        $text = trim((string)($content ?? ''));
        if ($text === '' || ($text[0] ?? '') !== '{') {
            return [];
        }

        $decoded = json_decode($text, true);
        return is_array($decoded) ? $decoded : [];
    }
}
