<?php

namespace App\ViewModels\Page;

use App\Exceptions\NotFoundException;
use App\Models\Database\Content\Page;

final class PublicPageViewModel
{
    public function __construct(
        public readonly Page $page,
        public readonly string $title,
        public readonly string|array $css,
        public readonly string $mainClass,
        public readonly string $viewFolder,
        public readonly array $sections,
    ) {}

    // Maps one DB-backed public page into the landing-page viewmodel expected by the shared renderer. //
    public static function forLanding(Page $page): self
    {
        return self::map($page, false);
    }

    // Maps one DB-backed public page into the detail-page viewmodel expected by the shared renderer. //
    public static function forDetail(Page $page): self
    {
        return self::map($page, true);
    }

    // Maps one DB-backed page definition into a single public page render configuration. //
    private static function map(Page $page, bool $isDetailPage): self
    {
        $viewFolder = self::resolveViewFolder($page);

        return new self(
            page: $page,
            title: self::resolveTitle($page),
            css: self::resolveCss($viewFolder, $isDetailPage),
            mainClass: self::resolveMainClass($viewFolder, $isDetailPage),
            viewFolder: $viewFolder,
            sections: array_map(
                fn($section): PublicPageSectionViewModel => PublicPageSectionViewModel::fromSection($page, $section, $viewFolder),
                $page->sections
            ),
        );
    }

    // Resolves the shared section folder from the persisted page-definition code. //
    private static function resolveViewFolder(Page $page): string
    {
        return match ($page->pageDefinitionCode) {
            'fixed-home' => 'home',
            'landing-yummy', 'detail-yummy-event' => 'yummy',
            'landing-jazz', 'detail-jazz-event' => 'jazz',
            'landing-dance', 'detail-dance-artist' => 'dance',
            'landing-history', 'detail-history-event' => 'history',
            'landing-stories', 'detail-stories-event' => 'story',
            default => throw new NotFoundException('The requested page template could not be resolved.'),
        };
    }

    // Resolves the page title shown in the browser head. //
    private static function resolveTitle(Page $page): string
    {
        $title = trim((string) ($page->title ?? ''));

        return $title !== '' ? $title : 'Haarlem Festival';
    }

    // Resolves the CSS bundle for the selected public page template. //
    private static function resolveCss(string $viewFolder, bool $isDetailPage): string|array
    {
        if ($isDetailPage) {
            return match ($viewFolder) {
                'yummy' => '/css/yummy/detailPage.css',
                'jazz' => '/css/jazz/detail.css',
                'story' => '/css/story/detailPage.css',
                'dance' => '/css/dance/artist-detail.css',
                'history' => ['/css/history/history.css', '/css/history/history-detail.css'],
                default => '/css/style.css',
            };
        }

        return match ($viewFolder) {
            'home' => '/css/homepage/index.css',
            'yummy' => '/css/yummy/homePage.css',
            'jazz' => '/css/jazz/jazz.css',
            'story' => '/css/story/homePage.css',
            'dance' => '/css/dance/dance.css',
            'history' => '/css/history/history.css',
            default => '/css/style.css',
        };
    }

    // Resolves the main CSS hook class used by the shared public page templates. //
    private static function resolveMainClass(string $viewFolder, bool $isDetailPage): string
    {
        if ($isDetailPage) {
            return match ($viewFolder) {
                'jazz' => 'jazz jazz-detail',
                'yummy' => 'yummy yummy-detail',
                'story' => 'story story-detail',
                'dance' => 'dance dance-detail',
                'history' => 'history history-detail',
                default => 'flex-grow-1',
            };
        }

        return match ($viewFolder) {
            'home' => 'homepage',
            'jazz' => 'jazz',
            'yummy' => 'yummy',
            'story' => 'story',
            'dance' => 'dance',
            'history' => 'history',
            default => 'flex-grow-1',
        };
    }
}
