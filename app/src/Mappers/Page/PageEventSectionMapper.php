<?php

namespace App\Mappers\Page;

final class PageEventSectionMapper
{
    public function __construct(
        private ?PageStoryAggregateMapper $aggregateMapper = null,
        private ?PageStoryLandingSectionMapper $landingSectionMapper = null,
        private ?PageStoryScheduleSectionMapper $scheduleSectionMapper = null,
    ) {
        $this->aggregateMapper = $aggregateMapper ?? new PageStoryAggregateMapper();
        $this->landingSectionMapper = $landingSectionMapper ?? new PageStoryLandingSectionMapper();
        $this->scheduleSectionMapper = $scheduleSectionMapper ?? new PageStoryScheduleSectionMapper();
    }

    // This builds the typed Story landing cards and uses the Story aggregate mapper and Story landing mapper.
    public function buildLandingCards(): array
    {
        return $this->landingSectionMapper->buildLandingCards($this->aggregateMapper->buildAggregates());
    }

    // This builds the typed Story schedule groups and uses the Story aggregate mapper and Story schedule mapper.
    public function buildScheduleGroups(): array
    {
        return $this->scheduleSectionMapper->buildScheduleGroups($this->aggregateMapper->buildAggregates());
    }

    // This builds the typed Story detail section data and uses the Story aggregate mapper for the live Story data.
    public function buildDetailSectionData(int $eventId): object
    {
        return $this->aggregateMapper->buildDetailSectionData($eventId);
    }
}
