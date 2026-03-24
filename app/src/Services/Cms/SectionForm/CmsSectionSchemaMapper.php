<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionImageFieldDefinition;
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

    // This returns the schema for the current shared page context and section type.
    public function map(string $context, string $sectionType): CmsSectionSchema
    {
        if ($context === 'home') {
            return $this->mapHomeSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'stories_landing' && $sectionType === 'hero_banner') {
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
                replaceStructuredPayload: true,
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

    // This maps the homepage onto explicit shared section ownership.
    private function mapHomeSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero_banner' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('eyebrow', 'Eyebrow', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('wordmark', 'Wordmark', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('ribbonText', 'Ribbon Text', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('imageAlt', 'Image Alt Text', 'text', 'text', 255),
                ],
            ),
            'about_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: true,
                contentUsesTextEditor: true,
                fields: [
                    new CmsSectionFieldDefinition('statsDaysLabel', 'Days Label', 'text', 'text', 80),
                    new CmsSectionFieldDefinition('statsEventsLabel', 'Event Types Label', 'text', 'text', 80),
                    new CmsSectionFieldDefinition('statsVenuesLabel', 'Venues Label', 'text', 'text', 80),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('secondaryImage', 'Secondary Collage Image'),
                ],
            ),
            'explore' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: true,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                contentUsesTextEditor: true,
            ),
            'explore_tile_a',
            'explore_tile_b',
            'explore_tile_c',
            'explore_tile_d' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            'history_card',
            'stories_card',
            'jazz_card',
            'dance_card',
            'yummy_card' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: true,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                contentUsesTextEditor: true,
            ),
            'locations' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                contentUsesTextEditor: true,
                fields: [
                    new CmsSectionFieldDefinition('filterHeading', 'Filter Heading', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('filterHelp', 'Filter Help', 'textarea', 'text', 500),
                    new CmsSectionFieldDefinition('allLabel', 'All Filter Label', 'text', 'text', 80),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('mapImage', 'Map Image'),
                ],
            ),
            default => null,
        };
    }

    // This builds the generic fallback schema used outside the specialized mappings.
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