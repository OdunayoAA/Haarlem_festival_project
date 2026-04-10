<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Database\Content\Page;
use App\Models\Database\Content\PageSection;

final class PageJazzPreparedFieldsEnricher
{
    public function __construct(private PageAssetPathMapper $assetPathMapper) {}

    // Prepares Jazz section-level fields so templates stay presentation-focused. //
    public function apply(Page $page, SectionType $type, PageSection $section): void
    {
        match ($type) {
            SectionType::AlbumsHighlights => $this->prepareAlbumsHighlights($section),
            SectionType::ArtistOverview => $this->prepareArtistOverview($section),
            SectionType::EventMeta => $this->prepareEventMeta($section),
            SectionType::EventHero => $this->prepareEventHero($section),
            SectionType::FestivalPasses => $this->prepareFestivalPasses($page, $section),
            default => null,
        };
    }

    private function prepareAlbumsHighlights(PageSection $section): void
    {
        $payload = $this->decodePayload($section->content);
        $structuredAlbums = [];

        for ($index = 1; $index <= 3; $index++) {
            $title = trim((string) ($payload['album_' . $index . '_title'] ?? ''));
            $releaseDate = trim((string) ($payload['album_' . $index . '_release_date'] ?? ''));
            $description = trim((string) ($payload['album_' . $index . '_description'] ?? ''));
            $listenUrl = trim((string) ($payload['album_' . $index . '_listen_url'] ?? ''));
            $buttonText = trim((string) ($payload['album_' . $index . '_button_text'] ?? ''));
            $coverImage = $this->assetPathMapper->normalizeStoredImagePath((string) ($payload['album_' . $index . '_cover_image'] ?? ''));

            if (
                $title === ''
                && $releaseDate === ''
                && $description === ''
                && $listenUrl === ''
                && $buttonText === ''
                && $coverImage === ''
            ) {
                continue;
            }

            $structuredAlbums[] = $this->normalizedAlbumCard([
                'title' => $title,
                'releaseDate' => $releaseDate,
                'description' => $description,
                'listenUrl' => $listenUrl,
                'buttonText' => $buttonText,
                'coverImage' => $coverImage,
            ]);
        }

        $section->displayAlbums = $structuredAlbums !== []
            ? $structuredAlbums
            : array_values(array_map(
                fn($album) => $this->normalizedAlbumCard([
                    'title' => (string) ($album->title ?? ''),
                    'releaseDate' => (string) ($album->releaseDate ?? ''),
                    'description' => (string) ($album->description ?? ''),
                    'listenUrl' => (string) ($album->listenUrl ?? ''),
                    'buttonText' => (string) ($album->buttonText ?? 'LISTEN NOW'),
                    'coverImage' => (string) ($album->coverImage ?? ''),
                ]),
                is_array($section->albums) ? $section->albums : []
            ));
        $section->titleText = trim((string) ($section->title ?? 'Top Albums and EPs'));
        $section->emptyText = trim((string) ($payload['body'] ?? 'No albums available yet.'));
    }

    private function prepareArtistOverview(PageSection $section): void
    {
        $payload = $this->decodePayload($section->content);
        $events = is_array($section->events) ? $section->events : [];

        $section->emptyText = trim((string) ($payload['body'] ?? 'Jazz events will appear here once they are added in the CMS.'));
        $section->filterLabels = [
            'all' => trim((string) ($payload['allFilterLabel'] ?? 'ALL EVENTS')),
            'thu' => trim((string) ($payload['thursdayFilterLabel'] ?? 'THURSDAY')),
            'fri' => trim((string) ($payload['fridayFilterLabel'] ?? 'FRIDAY')),
            'sat' => trim((string) ($payload['saturdayFilterLabel'] ?? 'SATURDAY')),
            'sun' => trim((string) ($payload['sundayFilterLabel'] ?? 'SUNDAY')),
        ];

        $section->displayCards = array_map(function ($event): \stdClass {
            $title = trim((string) ($event->title ?? ''));
            $imageUrl = trim((string) ($event->cardImageUrl ?? ''));
            $sessions = is_array($event->sessionRows ?? null) ? $event->sessionRows : [];
            $detailHref = trim((string) ($event->detailUrl ?? '/jazz/' . urlencode((string) ($event->slug ?? ''))));
            $programHref = trim((string) ($event->programUrl ?? '/cart?event=' . urlencode((string) ($event->id ?? ''))));
            $sessionDaysAttr = trim((string) ($event->sessionDaysAttr ?? ''));
            $descriptionText = (string) ($event->descriptionPlain ?? '');

            if ($descriptionText === '') {
                $descriptionText = \App\Services\Admin\Cms\Text\CmsTextSanitizer::toPlainText((string) ($event->description ?? ''));
            }

            $card = new \stdClass();
            $card->title = $title;
            $card->sessions = $sessions;
            $card->detailHref = $detailHref;
            $card->programHref = $programHref;
            $card->sessionDaysAttr = $sessionDaysAttr;
            $card->descriptionText = $descriptionText;
            $card->backgroundImageUrl = $imageUrl;

            return $card;
        }, $events);
    }

    private function prepareEventMeta(PageSection $section): void
    {
        $payload = $this->decodePayload($section->content);

        $section->emptyText = trim((string) ($payload['body'] ?? 'No session information available yet.'));
        $section->labels = [
            'starts' => trim((string) ($payload['startsLabel'] ?? 'Starts:')),
            'ends' => trim((string) ($payload['endsLabel'] ?? 'Ends:')),
            'price' => trim((string) ($payload['priceLabel'] ?? 'Price:')),
            'location' => trim((string) ($payload['locationLabel'] ?? 'Location:')),
        ];
        $section->displaySessions = is_array($section->sessions) ? $section->sessions : [];
    }

    private function prepareEventHero(PageSection $section): void
    {
        $event = $section->event;
        $resolvedTitle = trim((string) ($section->title ?? ''));

        if ($resolvedTitle === '') {
            $resolvedTitle = trim((string) ($event->title ?? ''));
        }

        if ($resolvedTitle === '') {
            $resolvedTitle = 'Jazz Event';
        }

        $resolvedContent = trim((string) ($section->content ?? ''));
        if ($resolvedContent === '') {
            $resolvedContent = (string) ($event->description ?? '');
        }

        $videoUrl = trim((string) ($section->videoUrl ?? ($event->promo_video_url ?? '')));
        $videoPath = (string) (parse_url($videoUrl, PHP_URL_PATH) ?? '');
        $extension = strtolower(pathinfo($videoPath, PATHINFO_EXTENSION));
        $mimeType = match ($extension) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogv', 'ogg' => 'video/ogg',
            default => 'video/mp4',
        };

        $section->resolvedTitle = $resolvedTitle;
        $section->resolvedContent = $resolvedContent;
        $section->playableVideoUrl = $videoUrl;
        $section->videoMimeType = $mimeType;
        $section->hasPlayableVideo = $this->isSupportedDirectVideoUrl($videoUrl);
    }

    private function prepareFestivalPasses(Page $page, PageSection $section): void
    {
        $eventId = (int) ($section->eventId ?? ($section->event?->id ?? $page->eventId ?? 0));
        $section->eventId = $eventId;

        $slug = trim((string) ($page->slug ?? ''));
        $section->returnTo = $slug !== '' ? '/' . ltrim($slug, '/') : '/jazz';

        $passes = is_array($section->passes) ? $section->passes : [];
        $section->passes = array_map(function ($pass): \stdClass {
            $prepared = new \stdClass();
            $prepared->id = (int) ($pass->id ?? 0);
            $prepared->imageUrl = trim((string) ($pass->imageUrl ?? ''));
            $prepared->title = (string) ($pass->title ?? '');
            $prepared->subtitle = $pass->subtitle ?? null;
            $prepared->badgeText = $pass->badgeText ?? null;
            $prepared->disclaimer = $pass->disclaimer ?? null;
            $prepared->buttonText = $pass->buttonText ?? 'BUY A PASS';
            $prepared->displayPrice = "\u{20AC}" . number_format((float) ($pass->price ?? 0), 2);

            return $prepared;
        }, $passes);
    }

    private function decodePayload(?string $content): array
    {
        $decoded = json_decode((string) $content, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function normalizedAlbumCard(array $album): \stdClass
    {
        $normalized = new \stdClass();
        $normalized->title = (string) ($album['title'] ?? '');
        $normalized->releaseDate = (string) ($album['releaseDate'] ?? '');
        $normalized->description = (string) ($album['description'] ?? '');
        $normalized->listenUrl = (string) ($album['listenUrl'] ?? '');
        $normalized->buttonText = (string) ($album['buttonText'] ?? 'LISTEN NOW');
        $normalized->coverImage = (string) ($album['coverImage'] ?? '');

        return $normalized;
    }

    private function isSupportedDirectVideoUrl(string $videoUrl): bool
    {
        if ($videoUrl === '') {
            return false;
        }

        $path = (string) (parse_url($videoUrl, PHP_URL_PATH) ?? '');
        if ($path === '') {
            return false;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($extension, ['mp4', 'webm', 'ogv', 'ogg'], true);
    }
}
