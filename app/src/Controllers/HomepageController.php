<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\Models\PageSection;
use App\Services\Homepage\HomepageService;
use App\Services\Homepage\IHomepageService;
use App\ViewModels\Homepage\AboutSectionViewModel;
use App\ViewModels\Homepage\ExploreSectionViewModel;
use App\ViewModels\Homepage\ExploreTileViewModel;
use App\ViewModels\Homepage\FoodSectionViewModel;
use App\ViewModels\Homepage\HeroSectionViewModel;
use App\ViewModels\Homepage\HomepageViewModel;
use App\ViewModels\Homepage\LocationsSectionViewModel;
use App\ViewModels\Homepage\PromoSectionViewModel;
use App\ViewModels\Homepage\StatsSectionViewModel;
use Exception;

final class HomepageController extends Controller
{
    public function __construct(
        private ?IHomepageService $homepageService = null,
    ) {
        $this->homepageService = $homepageService ?? new HomepageService();
    }

    public function index(array $vars = []): void
    {
        try {
            $page = $this->homepageService->getPage();

            if ($page === null || $page->id === null) {
                $this->renderNotFound('Homepage not found.');
                return;
            }

            $sections = $this->homepageService->getSections();
            $viewModel = $this->buildHomepageViewModel($sections);

            $this->view('home/index', ['viewModel' => $viewModel]);
        } catch (Exception $exception) {
            $this->renderInternalError($exception->getMessage());
        }
    }

    /**
     * @param PageSection[] $sections
     */
    private function buildHomepageViewModel(array $sections): HomepageViewModel
    {
        $heroSection = $this->findFirstSection($sections, 'hero');
        $statsSection = $this->findFirstSection($sections, 'stats');
        $aboutSection = $this->findFirstSection($sections, 'about');
        $exploreSection = $this->findFirstSection($sections, 'explore');
        $historySection = $this->findFirstSection($sections, 'history');
        $storiesSection = $this->findFirstSection($sections, 'stories');
        $promoJazzSection = $this->findFirstSection($sections, 'promo_jazz');
        $promoLateSection = $this->findFirstSection($sections, 'promo_late');
        $foodSection = $this->findFirstSection($sections, 'food');
        $locationsSection = $this->findFirstSection($sections, 'locations');

        $heroContent = $this->decodeJsonContent($heroSection?->content);
        $statsContent = $this->decodeJsonContent($statsSection?->content);
        $aboutContent = $this->decodeJsonContent($aboutSection?->content);
        $exploreContent = $this->decodeJsonContent($exploreSection?->content);
        $historyContent = $this->decodeJsonContent($historySection?->content);
        $storiesContent = $this->decodeJsonContent($storiesSection?->content);
        $promoJazzContent = $this->decodeJsonContent($promoJazzSection?->content);
        $promoLateContent = $this->decodeJsonContent($promoLateSection?->content);
        $foodContent = $this->decodeJsonContent($foodSection?->content);
        $locationsContent = $this->decodeJsonContent($locationsSection?->content);

        $tileASection = $this->findFirstSection($sections, 'explore_tile_a');
        $tileBSection = $this->findFirstSection($sections, 'explore_tile_b');
        $tileCSection = $this->findFirstSection($sections, 'explore_tile_c');
        $tileDSection = $this->findFirstSection($sections, 'explore_tile_d');

        return new HomepageViewModel(
            hero: new HeroSectionViewModel(
                kicker: (string) ($heroContent['kicker'] ?? ''),
                title: (string) ($heroSection?->title ?? ''),
                subtitle: (string) ($heroContent['subtitle'] ?? ''),
                imagePath: $this->normalizeImagePath((string) ($heroSection?->imageUrl ?? '')),
                imageAlt: (string) ($heroContent['imageAlt'] ?? ''),
            ),
            stats: new StatsSectionViewModel(
                days: (int) ($statsContent['days'] ?? 0),
                eventCount: (int) ($statsContent['eventCount'] ?? 0),
                venueCountLabel: (string) ($statsSection?->title ?? ''),
                venueCountSubLabel: (string) ($statsContent['venueCountSubLabel'] ?? ''),
                imageLeftPath: $this->normalizeImagePath((string) ($statsContent['imageLeftPath'] ?? '')),
                imageLeftAlt: (string) ($statsContent['imageLeftAlt'] ?? ''),
                imageRightPath: $this->normalizeImagePath((string) ($statsContent['imageRightPath'] ?? '')),
                imageRightAlt: (string) ($statsContent['imageRightAlt'] ?? ''),
                daysLabel: (string) ($statsContent['daysLabel'] ?? ''),
                eventsLabel: (string) ($statsContent['eventsLabel'] ?? ''),
                venuesLabel: (string) ($statsContent['venuesLabel'] ?? ''),
            ),
            about: new AboutSectionViewModel(
                kicker: (string) ($aboutContent['kicker'] ?? ''),
                title: (string) ($aboutSection?->title ?? ''),
                bodyHtml: (string) ($aboutContent['bodyHtml'] ?? ''),
            ),
            explore: new ExploreSectionViewModel(
                kicker: (string) ($exploreContent['kicker'] ?? ''),
                title: (string) ($exploreSection?->title ?? ''),
                bodyHtml: (string) ($exploreContent['bodyHtml'] ?? ''),
                buttonLabel: (string) ($exploreContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($exploreContent['buttonHref'] ?? ''),
                tileA: $this->buildExploreTileViewModel($tileASection),
                tileB: $this->buildExploreTileViewModel($tileBSection),
                tileC: $this->buildExploreTileViewModel($tileCSection),
                tileD: $this->buildExploreTileViewModel($tileDSection),
            ),
            history: new PromoSectionViewModel(
                kicker: (string) ($historyContent['kicker'] ?? ''),
                title: (string) ($historySection?->title ?? ''),
                body: (string) ($historyContent['bodyHtml'] ?? ''),
                buttonLabel: (string) ($historyContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($historyContent['buttonHref'] ?? ''),
                imagePath: $this->normalizeImagePath((string) ($historySection?->imageUrl ?? '')),
                imageAlt: (string) ($historyContent['imageAlt'] ?? ''),
            ),
            stories: new PromoSectionViewModel(
                kicker: (string) ($storiesContent['kicker'] ?? ''),
                title: (string) ($storiesSection?->title ?? ''),
                body: (string) ($storiesContent['bodyHtml'] ?? ''),
                buttonLabel: (string) ($storiesContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($storiesContent['buttonHref'] ?? ''),
                imagePath: $this->normalizeImagePath((string) ($storiesSection?->imageUrl ?? '')),
                imageAlt: (string) ($storiesContent['imageAlt'] ?? ''),
            ),
            promoJazz: new PromoSectionViewModel(
                kicker: (string) ($promoJazzContent['tag'] ?? ''),
                title: (string) ($promoJazzSection?->title ?? ''),
                body: (string) ($promoJazzContent['body'] ?? ''),
                buttonLabel: (string) ($promoJazzContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($promoJazzContent['buttonHref'] ?? ''),
                imagePath: $this->normalizeImagePath((string) ($promoJazzSection?->imageUrl ?? '')),
                imageAlt: (string) ($promoJazzContent['imageAlt'] ?? ''),
            ),
            promoLate: new PromoSectionViewModel(
                kicker: (string) ($promoLateContent['tag'] ?? ''),
                title: (string) ($promoLateSection?->title ?? ''),
                body: (string) ($promoLateContent['body'] ?? ''),
                buttonLabel: (string) ($promoLateContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($promoLateContent['buttonHref'] ?? ''),
                imagePath: $this->normalizeImagePath((string) ($promoLateSection?->imageUrl ?? '')),
                imageAlt: (string) ($promoLateContent['imageAlt'] ?? ''),
            ),
            food: new FoodSectionViewModel(
                backgroundWord: (string) ($foodContent['bgWord'] ?? ''),
                title: (string) ($foodSection?->title ?? ''),
                subtitle: (string) ($foodContent['subtitle'] ?? ''),
                bodyHtml: (string) ($foodContent['bodyHtml'] ?? ''),
                buttonLabel: (string) ($foodContent['buttonLabel'] ?? ''),
                buttonHref: (string) ($foodContent['buttonHref'] ?? ''),
                imageLeftPath: $this->normalizeImagePath((string) ($foodContent['imageLeftPath'] ?? '')),
                imageLeftAlt: (string) ($foodContent['imageLeftAlt'] ?? ''),
                imageRightPath: $this->normalizeImagePath((string) ($foodContent['imageRightPath'] ?? '')),
                imageRightAlt: (string) ($foodContent['imageRightAlt'] ?? ''),
                floatingImageOnePath: $this->normalizeImagePath((string) ($foodContent['floatingImageOnePath'] ?? '')),
                floatingImageOneAlt: (string) ($foodContent['floatingImageOneAlt'] ?? ''),
                floatingImageTwoPath: $this->normalizeImagePath((string) ($foodContent['floatingImageTwoPath'] ?? '')),
                floatingImageTwoAlt: (string) ($foodContent['floatingImageTwoAlt'] ?? ''),
            ),
            locations: new LocationsSectionViewModel(
                title: (string) ($locationsSection?->title ?? ''),
                subtitle: (string) ($locationsContent['subtitle'] ?? ''),
                filterTitle: (string) ($locationsContent['filterTitle'] ?? ''),
                filterHelp: (string) ($locationsContent['filterHelp'] ?? ''),
                filterLabels: $this->filterLabelsFromContent($locationsContent),
                bodyHtml: (string) ($locationsContent['bodyHtml'] ?? ''),
                mapImagePath: $this->normalizeImagePath((string) ($locationsSection?->imageUrl ?? '')),
                mapImageAlt: (string) ($locationsContent['mapImageAlt'] ?? ''),
            ),
        );
    }

    private function buildExploreTileViewModel(?PageSection $section): ExploreTileViewModel
    {
        return new ExploreTileViewModel(
            mode: (string) ($section?->title ?? ''),
            text: (string) ($section?->content ?? ''),
            imagePath: $this->normalizeImagePath((string) ($section?->imageUrl ?? '')),
            imageAlt: '',
        );
    }

    /**
     * @param array<string, mixed> $content
     * @return string[]
     */
    private function filterLabelsFromContent(array $content): array
    {
        return array_values(array_filter([
            (string) ($content['filterShowAllLabel'] ?? ''),
            (string) ($content['filterFoodLabel'] ?? ''),
            (string) ($content['filterMusicLabel'] ?? ''),
            (string) ($content['filterJazzLabel'] ?? ''),
            (string) ($content['filterStoryLabel'] ?? ''),
            (string) ($content['filterHistoryLabel'] ?? ''),
            (string) ($content['filterDanceLabel'] ?? ''),
        ], static fn(string $label): bool => trim($label) !== ''));
    }

    /**
     * @param PageSection[] $sections
     */
    private function findFirstSection(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->sectionType === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonContent(?string $content): array
    {
        $text = trim((string) $content);

        if ($text === '' || !str_starts_with($text, '{')) {
            return [];
        }

        $decoded = json_decode($text, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function normalizeImagePath(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '') {
            return '';
        }

        if (str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        return '/assets/media/' . $trimmed;
    }

    private function renderNotFound(string $message): void
    {
        http_response_code(404);
        $this->error($message);
        $this->view('Shared/error');
    }

    private function renderInternalError(string $message): void
    {
        http_response_code(500);
        $this->error($message);
        $this->view('Shared/error');
    }
}