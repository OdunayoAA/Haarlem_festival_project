<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionSchema;

final class CmsSectionSchemaMapper
{
    private const BASIC_IMAGE_SECTION_TYPES = [
        'hero', 'hero_banner', 'about_section', 'about_us', 'gallery', 'history', 'stories',
        'jazz_card', 'yummy_card', 'dance_card', 'stories_card', 'history_card',
        'explore_tile_a', 'explore_tile_b', 'explore_tile_c', 'explore_tile_d', 'event_hero',
    ];

    public function __construct(
        private CmsSectionStoryLandingSchemaMapper $storyLandingSchemaMapper = new CmsSectionStoryLandingSchemaMapper(),
        private CmsSectionStoryDetailSchemaMapper $storyDetailSchemaMapper = new CmsSectionStoryDetailSchemaMapper(),
    ) {}

    // Loads the generic section schema for the current shared page context and section type.
    public function map(string $context, string $sectionType): CmsSectionSchema
    {
        if (in_array($context, ['home', 'stories_landing'], true) && $sectionType === 'hero_banner') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('eyebrow', 'Eyebrow', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('subline', 'Subline', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('subtitle', 'Body', 'textarea', 'html', 2000),
                    new CmsSectionFieldDefinition('imageAlt', 'Image Alt Text', 'text', 'text', 255),
                ],
            );
        }

        if ($context === 'home' && $sectionType === 'about_section') {
            return new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: true,
                contentUsesTextEditor: true,
                fields: [
                    new CmsSectionFieldDefinition('featureTitle', 'Feature Title', 'text', 'text', 160),
                    new CmsSectionFieldDefinition('featureBody', 'Feature Body', 'textarea', 'html', 3000),
                    new CmsSectionFieldDefinition('featureButtonLabel', 'Feature Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('featureButtonHref', 'Feature Button URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('experienceEyebrow', 'Experience Eyebrow', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('statsDaysLabel', 'Stats Days Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('statsEventsLabel', 'Stats Event Types Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('statsVenuesLabel', 'Stats Venues Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('locationsTitle', 'Locations Title', 'text', 'text', 160),
                    new CmsSectionFieldDefinition('locationsSubtitle', 'Locations Subtitle', 'textarea', 'text', 500),
                    new CmsSectionFieldDefinition('locationsFilterHeading', 'Locations Filter Heading', 'text', 'text', 160),
                    new CmsSectionFieldDefinition('locationsFilterHelp', 'Locations Filter Help', 'textarea', 'text', 500),
                    new CmsSectionFieldDefinition('locationsAllLabel', 'Locations All Filter Label', 'text', 'text', 80),
                ],
            );
        }

        if ($context === 'stories_landing') {
            return $this->storyLandingSchemaMapper->map($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'stories_detail') {
            return $this->storyDetailSchemaMapper->map($sectionType) ?? $this->defaultSchema($sectionType);
        }

        return $this->defaultSchema($sectionType);
    }

    // Builds the fallback generic section schema used when no special CMS shape exists.
    private function defaultSchema(string $sectionType): CmsSectionSchema
    {
        return new CmsSectionSchema(
            showTitle: true,
            showContent: true,
            showImageUpload: in_array($sectionType, self::BASIC_IMAGE_SECTION_TYPES, true),
            showButton: in_array($sectionType, ['jazz_card', 'yummy_card', 'dance_card', 'stories_card', 'history_card', 'stories', 'history'], true),
            showLabelText: false,
            showSubtitle: in_array($sectionType, ['hero', 'hero_banner', 'event_hero'], true),
            preserveRawContent: false,
        );
    }
}
