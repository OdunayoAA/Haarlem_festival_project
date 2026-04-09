<?php

namespace App\ViewModels\Home;

use App\Models\Database\Event\EventType;
use App\Models\Database\Content\PageSection;

/**
 * ViewModel for the homepage locations / map section.
 * Encapsulates the event-type visual config and the ordered location data.
 */
final class HomeLocationsViewModel
{
    /**
     * @param array<string, array{label:string, color:string, slug:string, icon:string}> $eventTypeConfig
     * @param array<int, array{location:\App\Models\Database\Venue\Location, tags:string[]}>            $locationsWithTags
     */
    public function __construct(
        public readonly string $title,
        public readonly array  $eventTypeConfig,
        public readonly array  $locationsWithTags,
    ) {}

    /**
     * Builds the locations ViewModel from pre-fetched repository data and the CMS section.
     *
     * @param array<int, array{location:\App\Models\Database\Venue\Location, tags:string[]}> $locationsWithTags
     * @param EventType[]                                                      $eventTypes
     */
    public static function fromData(array $locationsWithTags, array $eventTypes, PageSection $section): self
    {
        $visualConfig = self::buildVisualConfig();
        $eventTypeConfig = self::buildOrderedConfig($eventTypes, $visualConfig);

        return new self(
            title:             trim((string) ($section->title ?? '')),
            eventTypeConfig:   $eventTypeConfig,
            locationsWithTags: $locationsWithTags,
        );
    }

    /**
     * Returns the hardcoded visual config keyed by event type name.
     * Icons are 24Ã—24 Material Design SVG path strings.
     *
     * @return array<string, array{label:string, color:string, slug:string, icon:string}>
     */
    private static function buildVisualConfig(): array
    {
        return [
            'Yummy'   => ['label' => 'Yummy',        'color' => '#f97316', 'slug' => 'yummy',
                          'icon'  => 'M11 9H9V2H7v7H5V2H3v7c0 2.12 1.66 3.84 3.75 3.97V22h2.5v-9.03C11.34 12.84 13 11.12 13 9V2h-2v7zm5-3v8h2.5v8H21V2c-2.76 0-5 2.24-5 4z'],
            'Jazz'    => ['label' => 'Jazz',          'color' => '#EAB308', 'slug' => 'jazz',
                          'icon'  => 'M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z'],
            'Stories' => ['label' => 'Story Telling', 'color' => '#3B82F6', 'slug' => 'stories',
                          'icon'  => 'M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-.6-.45-1.25-.75-2-1zm0 13.5c-1.1-.35-2.3-.5-3.5-.5-1.7 0-4.15.65-5.5 1.5V8c1.35-.85 3.8-1.5 5.5-1.5 1.2 0 2.4.15 3.5.5v11.5z'],
            'History' => ['label' => 'History',       'color' => '#6F1D1B', 'slug' => 'history',
                          'icon'  => 'M22 11V9L12 2 2 9v2h2v9H2v2h20v-2h-2v-9h2zm-8 9h-4v-4h4v4zm3 0v-6H7v6H4v-9l8-6 8 6v9h-3z'],
            'Dance'   => ['label' => 'Dance',         'color' => '#8B5CF6', 'slug' => 'dance',
                          'icon'  => 'M13.49 5.48c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm-3.6 13.9l1-4.4 2.1 2v6h2v-7.5l-2.1-2 .6-3c1.3 1.5 3.3 2.5 5.5 2.5v-2c-1.9 0-3.5-1-4.3-2.4l-1-1.6c-.4-.6-1-1-1.7-1-.3 0-.5.1-.8.1l-5.2 2.2v4.7h2v-3.4l1.8-.7-1.6 8.1-4.9-1-.4 2 7 1.4z'],
        ];
    }

    /**
     * Builds the event type config in preferred display order from the DB event types.
     *
     * @param EventType[]                                                              $eventTypes
     * @param array<string, array{label:string, color:string, slug:string, icon:string}> $visualConfig
     * @return array<string, array{label:string, color:string, slug:string, icon:string}>
     */
    private static function buildOrderedConfig(array $eventTypes, array $visualConfig): array
    {
        $preferredOrder  = ['yummy', 'jazz', 'stories', 'history', 'dance'];
        $eventTypeConfig = [];

        foreach ($eventTypes as $et) {
            $cfg = $visualConfig[$et->name] ?? [
                'label' => $et->name,
                'color' => '#999999',
                'slug'  => strtolower($et->name),
                'icon'  => 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z',
            ];
            $eventTypeConfig[$cfg['slug']] = $cfg;
        }

        $ordered = [];
        foreach ($preferredOrder as $slug) {
            if (isset($eventTypeConfig[$slug])) {
                $ordered[$slug] = $eventTypeConfig[$slug];
            }
        }
        foreach ($eventTypeConfig as $slug => $cfg) {
            if (!isset($ordered[$slug])) {
                $ordered[$slug] = $cfg;
            }
        }

        return $ordered;
    }
}
