<?php

namespace App\Services\Story;

use App\Models\Event;
use App\Models\Story\StoryEventAggregate;

final class StoryAggregateLoader
{
    public function __construct(private ?StoryDataLoader $storyDataLoader = null)
    {
        $this->storyDataLoader = $storyDataLoader ?? new StoryDataLoader();
    }

    // Loads full Story event aggregates for the Story landing and schedule mappers using the shared StoryDataLoader.
    public function getStoryEventAggregates(): array
    {
        $aggregates = [];

        foreach ($this->storyDataLoader->getStoryEvents() as $event) {
            $aggregate = $this->buildEventAggregate($event);

            if ($aggregate !== null) {
                $aggregates[] = $aggregate;
            }
        }

        return $aggregates;
    }

    // Builds one Story event aggregate from shared event, page, session, price, and image data.
    private function buildEventAggregate(Event $event): ?StoryEventAggregate
    {
        if ($event->id === null) {
            return null;
        }

        return new StoryEventAggregate(
            event: $event,
            page: $this->storyDataLoader->getPageByEventId($event->id),
            sessions: $this->storyDataLoader->getSessionsForEvent($event->id),
            prices: $this->storyDataLoader->getPricesForEvent($event->id),
            images: $this->storyDataLoader->getImagesForEvent($event->id),
        );
    }
}
