<?php

namespace App\ViewModels;

use App\Enum\UserRole;
use App\Framework\Csrf;
use App\Models\Page;
use App\Models\PageSection;

final class HomepageViewModel
{
    public string $title = 'Haarlem Festival';
    public ?string $css  = '/css/homepage/index.css';
    public string $formAction = '/admin/homepage';

    /** @var array<string,mixed>|null */
    public ?array $user;

    public ?string $role;

    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $primaryActions;

    /** @var array<int,array{href:string,label:string,class:string}> */
    public array $ctaActions;

    public array $img = [];

    public HomepageContentViewModel $home;

    public Page $page;

    /** @var PageSection[] */
    public array $sections;

    public string $csrf;

    /** @param array<string,mixed>|null $user */
    /** @param PageSection[] $sections */
    // Build homepage view model for public/admin rendering.
    public function __construct(?array $user, Page $page, array $sections)
    {
        $this->user = $user;
        $this->role = $user['role'] ?? null;
        $this->page = $page;
        $this->sections = $sections;

        $this->primaryActions = $this->buildPrimaryActions($this->role);
        $this->ctaActions = $this->buildCtaActions($this->user, $this->role);
        $this->img = [];
        $this->home = HomepageContentViewModel::fromSections($sections);
        $this->csrf = Csrf::token();
    }

    /** @param PageSection[] $sections */
    // Build homepage view model for admin edit screen.
    public static function forHomepageEdit(Page $page, array $sections, string $formAction = '/admin/homepage'): self
    {
        $vm = new self(null, $page, $sections);
        $vm->title = 'Homepage CMS';
        $vm->css = '/css/homepage/homepage_edit.css';
        $vm->formAction = $formAction;
        return $vm;
    }

    /** @return array<int,array{href:string,label:string,class:string}> */
    // Build primary CTA actions based on current user role.
    private function buildPrimaryActions(?string $role): array
    {
        if ($role === UserRole::Admin->value) {
            return [
                ['href' => '/users',   'label' => 'Manage users', 'class' => 'btn btn-primary btn-lg'],
                ['href' => '/profile', 'label' => 'My profile',   'class' => 'btn btn-outline-primary btn-lg'],
            ];
        }

        if ($role === UserRole::Customer->value) {
            return [
                ['href' => '/profile',     'label' => 'My profile',    'class' => 'btn btn-primary btn-lg'],
                ['href' => '/changeEmail', 'label' => 'Change email',  'class' => 'btn btn-outline-primary btn-lg'],
            ];
        }

        return [
            ['href' => '/login',    'label' => 'Login',          'class' => 'btn btn-primary btn-lg'],
            ['href' => '/register', 'label' => 'Create account', 'class' => 'btn btn-outline-primary btn-lg'],
        ];
    }

    /** @return array<int,array{href:string,label:string,class:string}> */
    // Build secondary CTA actions based on login and role state.
    private function buildCtaActions(?array $user, ?string $role): array
    {
        if (!$user) {
            return [
                ['href' => '/register', 'label' => 'Create an account', 'class' => 'btn btn-primary'],
                ['href' => '/login',    'label' => 'Login',             'class' => 'btn btn-outline-primary'],
            ];
        }

        if ($role === UserRole::Admin->value) {
            return [
                ['href' => '/users',   'label' => 'Open admin panel', 'class' => 'btn btn-primary'],
                ['href' => '/profile', 'label' => 'My profile',       'class' => 'btn btn-outline-primary'],
            ];
        }

        return [
            ['href' => '/profile',     'label' => 'Go to profile', 'class' => 'btn btn-primary'],
            ['href' => '/changeEmail', 'label' => 'Change email',  'class' => 'btn btn-outline-primary'],
        ];
    }
}

final class HomepageContentViewModel
{
    public HeroSectionViewModel $hero;
    public StatsSectionViewModel $stats;
    public AboutSectionViewModel $about;
    public ExploreSectionViewModel $explore;
    public StoryBlockSectionViewModel $history;
    public StoryBlockSectionViewModel $stories;
    public StoryBlockSectionViewModel $promoJazz;
    public StoryBlockSectionViewModel $promoLate;
    public FoodSectionViewModel $food;
    public LocationsSectionViewModel $locations;

    // Initialize typed homepage section view models with defaults.
    public function __construct()
    {
        $this->hero = new HeroSectionViewModel();
        $this->stats = new StatsSectionViewModel();
        $this->about = new AboutSectionViewModel();
        $this->explore = new ExploreSectionViewModel();
        $this->history = new StoryBlockSectionViewModel();
        $this->stories = new StoryBlockSectionViewModel();
        $this->promoJazz = new StoryBlockSectionViewModel();
        $this->promoLate = new StoryBlockSectionViewModel();
        $this->food = new FoodSectionViewModel();
        $this->locations = new LocationsSectionViewModel();
    }

    /** @param PageSection[] $sections */
    // Map persisted homepage sections into explicit homepage content properties.
    public static function fromSections(array $sections): self
    {
        $home = new self();

        $hero = self::sectionByType($sections, 'hero');
        if ($hero !== null) {
            $payload = self::decodePayload($hero->content);
            $home->hero->title = self::stringValue($hero->title);
            $home->hero->kicker = self::stringValue($payload['kicker'] ?? null);
            $home->hero->subtitle = self::stringValue($payload['subtitle'] ?? null);
            $home->hero->imagePath = self::stringValue($hero->image_url);
        }

        $stats = self::sectionByType($sections, 'stats');
        if ($stats !== null) {
            $payload = self::decodePayload($stats->content);
            $home->stats->venueCountLabel = self::stringValue($stats->title);
            $home->stats->days = (int)($payload['days'] ?? 0);
            $home->stats->eventCount = (int)($payload['eventCount'] ?? 0);
            $home->stats->imageLeftPath = self::stringValue($payload['imageLeftPath'] ?? null);
            $home->stats->imageRightPath = self::stringValue($payload['imageRightPath'] ?? null);
        }

        $about = self::sectionByType($sections, 'about');
        if ($about !== null) {
            $payload = self::decodePayload($about->content);
            $home->about->title = self::stringValue($about->title);
            $home->about->kicker = self::stringValue($payload['kicker'] ?? null);
            $home->about->bodyHtml = self::stringValue($payload['bodyHtml'] ?? null);
        }

        $explore = self::sectionByType($sections, 'explore');
        if ($explore !== null) {
            $payload = self::decodePayload($explore->content);
            $home->explore->title = self::stringValue($explore->title);
            $home->explore->kicker = self::stringValue($payload['kicker'] ?? null);
            $home->explore->bodyHtml = self::stringValue($payload['bodyHtml'] ?? null);
            $home->explore->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->explore->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
        }

        self::applyTile($home, $sections, 'a');
        self::applyTile($home, $sections, 'b');
        self::applyTile($home, $sections, 'c');
        self::applyTile($home, $sections, 'd');

        $history = self::sectionByType($sections, 'history');
        if ($history !== null) {
            $payload = self::decodePayload($history->content);
            $home->history->title = self::stringValue($history->title);
            $home->history->kicker = self::stringValue($payload['kicker'] ?? null);
            $home->history->body = self::stringValue($payload['bodyHtml'] ?? null);
            $home->history->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->history->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
            $home->history->imagePath = self::stringValue($history->image_url);
        }

        $stories = self::sectionByType($sections, 'stories');
        if ($stories !== null) {
            $payload = self::decodePayload($stories->content);
            $home->stories->title = self::stringValue($stories->title);
            $home->stories->kicker = self::stringValue($payload['kicker'] ?? null);
            $home->stories->body = self::stringValue($payload['bodyHtml'] ?? null);
            $home->stories->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->stories->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
            $home->stories->imagePath = self::stringValue($stories->image_url);
        }

        $promoJazz = self::sectionByType($sections, 'promo_jazz');
        if ($promoJazz !== null) {
            $payload = self::decodePayload($promoJazz->content);
            $home->promoJazz->title = self::stringValue($promoJazz->title);
            $home->promoJazz->kicker = self::stringValue($payload['tag'] ?? null);
            $home->promoJazz->body = self::stringValue($payload['body'] ?? null);
            $home->promoJazz->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->promoJazz->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
            $home->promoJazz->imagePath = self::stringValue($promoJazz->image_url);
        }

        $promoLate = self::sectionByType($sections, 'promo_late');
        if ($promoLate !== null) {
            $payload = self::decodePayload($promoLate->content);
            $home->promoLate->title = self::stringValue($promoLate->title);
            $home->promoLate->kicker = self::stringValue($payload['tag'] ?? null);
            $home->promoLate->body = self::stringValue($payload['body'] ?? null);
            $home->promoLate->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->promoLate->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
            $home->promoLate->imagePath = self::stringValue($promoLate->image_url);
        }

        $food = self::sectionByType($sections, 'food');
        if ($food !== null) {
            $payload = self::decodePayload($food->content);
            $home->food->title = self::stringValue($food->title);
            $home->food->bgWord = self::stringValue($payload['bgWord'] ?? null);
            $home->food->subtitle = self::stringValue($payload['subtitle'] ?? null);
            $home->food->bodyHtml = self::stringValue($payload['bodyHtml'] ?? null);
            $home->food->buttonLabel = self::stringValue($payload['buttonLabel'] ?? null);
            $home->food->buttonHref = self::stringValue($payload['buttonHref'] ?? null);
            $home->food->imageLeftPath = self::stringValue($payload['imageLeftPath'] ?? null);
            $home->food->imageRightPath = self::stringValue($payload['imageRightPath'] ?? null);
        }

        $locations = self::sectionByType($sections, 'locations');
        if ($locations !== null) {
            $payload = self::decodePayload($locations->content);
            $home->locations->title = self::stringValue($locations->title);
            $home->locations->subtitle = self::stringValue($payload['subtitle'] ?? null);
            $home->locations->filterTitle = self::stringValue($payload['filterTitle'] ?? null);
            $home->locations->filterHelp = self::stringValue($payload['filterHelp'] ?? null);
            $home->locations->filterShowAllLabel = self::stringValue($payload['filterShowAllLabel'] ?? null);
            $home->locations->filterFoodLabel = self::stringValue($payload['filterFoodLabel'] ?? null);
            $home->locations->filterMusicLabel = self::stringValue($payload['filterMusicLabel'] ?? null);
            $home->locations->filterJazzLabel = self::stringValue($payload['filterJazzLabel'] ?? null);
            $home->locations->filterStoryLabel = self::stringValue($payload['filterStoryLabel'] ?? null);
            $home->locations->filterHistoryLabel = self::stringValue($payload['filterHistoryLabel'] ?? null);
            $home->locations->filterDanceLabel = self::stringValue($payload['filterDanceLabel'] ?? null);
            $home->locations->bodyHtml = self::stringValue($payload['bodyHtml'] ?? null);
            $home->locations->mapImagePath = self::stringValue($locations->image_url);
        }

        return $home;
    }

    /** @param PageSection[] $sections */
    // Apply one explore tile payload from section rows into content properties.
    private static function applyTile(self $home, array $sections, string $key): void
    {
        $section = self::sectionByType($sections, 'explore_tile_' . $key);
        if ($section === null) {
            return;
        }

        $tile = match ($key) {
            'a' => $home->explore->tileA,
            'b' => $home->explore->tileB,
            'c' => $home->explore->tileC,
            'd' => $home->explore->tileD,
            default => null,
        };

        if ($tile === null) {
            return;
        }

        $tile->mode = self::stringValue($section->title);
        $tile->text = self::stringValue($section->content);
        $tile->imagePath = self::stringValue($section->image_url);
    }

    /** @param PageSection[] $sections */
    // Find the first section row by type.
    private static function sectionByType(array $sections, string $sectionType): ?PageSection
    {
        foreach ($sections as $section) {
            if ($section->section_type === $sectionType) {
                return $section;
            }
        }

        return null;
    }

    // Decode JSON section payload safely.
    private static function decodePayload(?string $value): array
    {
        $decoded = json_decode((string)($value ?? ''), true);
        return is_array($decoded) ? $decoded : [];
    }

    // Convert one mixed value into a trimmed string value.
    private static function stringValue(mixed $value): string
    {
        $text = trim((string)($value ?? ''));
        return $text;
    }

}

final class HeroSectionViewModel
{
    // Initialize hero section data used by homepage views.
    public function __construct(
        public string $kicker = '',
        public string $title = '',
        public string $subtitle = '',
        public string $imagePath = '',
    ) {}
}

final class StatsSectionViewModel
{
    // Initialize statistics section data used by homepage views.
    public function __construct(
        public int $days = 0,
        public int $eventCount = 0,
        public string $venueCountLabel = '',
        public string $imageLeftPath = '',
        public string $imageRightPath = '',
    ) {}
}

final class AboutSectionViewModel
{
    // Initialize about section data used by homepage views.
    public function __construct(
        public string $kicker = '',
        public string $title = '',
        public string $bodyHtml = '',
    ) {}
}

final class ExploreTileSectionViewModel
{
    // Initialize one explore tile section data used by homepage views.
    public function __construct(
        public string $mode = '',
        public string $text = '',
        public string $imagePath = '',
    ) {}
}

final class ExploreSectionViewModel
{
    // Initialize explore section data used by homepage views.
    public function __construct(
        public string $kicker = '',
        public string $title = '',
        public string $bodyHtml = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public ExploreTileSectionViewModel $tileA = new ExploreTileSectionViewModel(),
        public ExploreTileSectionViewModel $tileB = new ExploreTileSectionViewModel(),
        public ExploreTileSectionViewModel $tileC = new ExploreTileSectionViewModel(),
        public ExploreTileSectionViewModel $tileD = new ExploreTileSectionViewModel(),
    ) {}
}

final class StoryBlockSectionViewModel
{
    // Initialize one shared story-like section data used by history/stories/promo blocks.
    public function __construct(
        public string $kicker = '',
        public string $title = '',
        public string $body = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public string $imagePath = '',
    ) {}
}

final class FoodSectionViewModel
{
    // Initialize food section data used by homepage views.
    public function __construct(
        public string $bgWord = '',
        public string $title = '',
        public string $subtitle = '',
        public string $bodyHtml = '',
        public string $buttonLabel = '',
        public string $buttonHref = '',
        public string $imageLeftPath = '',
        public string $imageRightPath = '',
    ) {}
}

final class LocationsSectionViewModel
{
    // Initialize locations section data used by homepage views.
    public function __construct(
        public string $title = '',
        public string $subtitle = '',
        public string $filterTitle = '',
        public string $filterHelp = '',
        public string $filterShowAllLabel = '',
        public string $filterFoodLabel = '',
        public string $filterMusicLabel = '',
        public string $filterJazzLabel = '',
        public string $filterStoryLabel = '',
        public string $filterHistoryLabel = '',
        public string $filterDanceLabel = '',
        public string $bodyHtml = '',
        public string $mapImagePath = '',
    ) {}
}