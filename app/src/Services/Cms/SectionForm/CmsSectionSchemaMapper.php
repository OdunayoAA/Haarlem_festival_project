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

        if ($context === 'jazz_detail') {
            return $this->mapJazzDetailSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'jazz_landing') {
            return $this->mapJazzLandingSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'yummy_landing') {
            return $this->mapYummyLandingSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'yummy_detail') {
            return $this->mapYummyDetailSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'dance_landing') {
            return $this->mapDanceLandingSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'dance_detail') {
            return $this->mapDanceDetailSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'history_landing') {
            return $this->mapHistoryLandingSchema($sectionType) ?? $this->defaultSchema($sectionType);
        }

        if ($context === 'history_detail') {
            return $this->mapHistoryDetailSchema($sectionType) ?? $this->defaultSchema($sectionType);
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
                showButton: false,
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

    // This maps the Jazz detail page onto the split event/content ownership used by the CMS.
    private function mapJazzDetailSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'event_hero' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Hero media comes from the Event CMS media fields. The back button is handled by the app.',
            ),
            'event_meta' => new CmsSectionSchema(
                showTitle: false,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                fields: [
                    new CmsSectionFieldDefinition('startsLabel', 'Starts Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('endsLabel', 'Ends Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('priceLabel', 'Price Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('locationLabel', 'Location Label', 'text', 'text', 60),
                ],
                formNotice: 'Date, time, price, and location values are generated from the real event sessions and ticket prices.',
            ),
            'event_description' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'The fallback description comes from the Event CMS description field when this content is left empty.',
            ),
            'albums_highlights' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                fields: [
                    new CmsSectionFieldDefinition('album_1_title', 'Album 1 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('album_1_release_date', 'Album 1 Release Date', 'date', 'text', 40),
                    new CmsSectionFieldDefinition('album_1_description', 'Album 1 Description', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('album_1_listen_url', 'Album 1 Listen URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('album_1_button_text', 'Album 1 Button Text', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('album_2_title', 'Album 2 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('album_2_release_date', 'Album 2 Release Date', 'date', 'text', 40),
                    new CmsSectionFieldDefinition('album_2_description', 'Album 2 Description', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('album_2_listen_url', 'Album 2 Listen URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('album_2_button_text', 'Album 2 Button Text', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('album_3_title', 'Album 3 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('album_3_release_date', 'Album 3 Release Date', 'date', 'text', 40),
                    new CmsSectionFieldDefinition('album_3_description', 'Album 3 Description', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('album_3_listen_url', 'Album 3 Listen URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('album_3_button_text', 'Album 3 Button Text', 'text', 'text', 60),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('album_1_cover_image', 'Album 1 Cover Image'),
                    new CmsSectionImageFieldDefinition('album_2_cover_image', 'Album 2 Cover Image'),
                    new CmsSectionImageFieldDefinition('album_3_cover_image', 'Album 3 Cover Image'),
                ],
                formNotice: 'Album cards are managed in this event block and rendered on the Jazz detail page.',
            ),
            'gallery' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Gallery images are managed in the Event CMS media section.',
            ),
            default => null,
        };
    }

    // This maps the Jazz landing page onto the split event/content ownership used by the CMS.
    private function mapJazzLandingSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero_banner' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: true,
                preserveRawContent: false,
            ),
            'about_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: true,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
                formNotice: 'Button Text is used as the small section label on the public Jazz landing page.',
                showButtonUrl: false,
            ),
            'artist_overview' => new CmsSectionSchema(
                showTitle: false,
                showContent: true,
                showImageUpload: false,
                showButton: true,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                fields: [
                    new CmsSectionFieldDefinition('allFilterLabel', 'All Filter Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('thursdayFilterLabel', 'Thursday Filter Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('fridayFilterLabel', 'Friday Filter Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('saturdayFilterLabel', 'Saturday Filter Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('sundayFilterLabel', 'Sunday Filter Label', 'text', 'text', 40),
                ],
                formNotice: 'Jazz event cards are generated from the real Jazz events, sessions, and artists.',
            ),
            'festival_passes' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: true,
                preserveRawContent: false,
                formNotice: 'Pass cards are generated from the Jazz festival pass records.',
            ),
            default => null,
        };
    }

    // This maps the Yummy landing page onto the DB-backed content blocks used by its public template.
    private function mapYummyLandingSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero_banner' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            'about_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            'how_it_works' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            'restaurant_cards' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Restaurant cards, filters, prices, and map entries are generated from the real Yummy events and sessions.',
            ),
            default => null,
        };
    }

    // This maps the Yummy detail page onto the split event/content ownership used by the CMS.
    private function mapYummyDetailSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: true,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Hero name, address, sessions, and hero image come from the Event CMS.',
            ),
            'about_us' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            'sessions_timing' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                fields: [
                    new CmsSectionFieldDefinition('availabilityLabel', 'Availability Label', 'text', 'text', 80),
                    new CmsSectionFieldDefinition('emptyStateLabel', 'Empty State Label', 'text', 'text', 160),
                    new CmsSectionFieldDefinition('sessionPrefix', 'Session Prefix Label', 'text', 'text', 40),
                ],
                formNotice: 'Session times come from the real event sessions, and the side image is managed in the Event CMS media section.',
            ),
            'pricing' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Ticket prices come from the real session prices, and the collage images are managed in the Event CMS media section.',
            ),
            'chef' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: true,
                fields: [
                    new CmsSectionFieldDefinition('arcText', 'Curved Badge Text', 'text', 'text', 120),
                ],
            ),
            'gallery' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Gallery images are managed in the Event CMS media section.',
            ),
            'reservation' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
            ),
            default => null,
        };
    }

    // This maps the Dance artist detail page onto the split artist/content ownership used by the CMS.
    private function mapDanceDetailSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'artist_hero' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
                formNotice: 'Hero image, top songs, and top albums come from the Dance Artist CMS.',
            ),
            'artist_tracks' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Track and album cards come from the Dance Artist CMS.',
            ),
            'artist_career' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Career media and stats come from the Dance Artist CMS.',
            ),
            'artist_schedule' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Schedule cards are generated from the linked Dance events and sessions.',
            ),
            'artist_gallery' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Gallery images are managed in the Dance Artist CMS.',
            ),
            'artist_platforms' => new CmsSectionSchema(
                showTitle: false,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
            ),
            default => null,
        };
    }

    // This maps the Dance landing page onto the split event/content ownership used by the CMS.
    private function mapDanceLandingSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero_banner' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
            ),
            'about_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: true,
                showButton: true,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
                formNotice: 'Button Text is used as the small section label on the public Dance landing page.',
                showButtonUrl: false,
            ),
            'artists_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                formNotice: 'Dance artist cards are generated from the Dance Artist CMS.',
            ),
            'program_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('allFilterLabel', 'All Days Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('fridayFilterLabel', 'Friday Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('saturdayFilterLabel', 'Saturday Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('sundayFilterLabel', 'Sunday Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('viewArtistLabel', 'View Artist Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('addToCartLabel', 'Add To Cart Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('popupTitle', 'Popup Title', 'text', 'text', 80),
                ],
                replaceStructuredPayload: true,
                formNotice: 'Program cards are generated from the linked Dance events and sessions.',
            ),
            'festival_passes' => new CmsSectionSchema(
                showTitle: true,
                showContent: true,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: true,
                preserveRawContent: false,
                formNotice: 'Pass cards are generated from the Dance festival pass records.',
            ),
            default => null,
        };
    }

    // This maps the History landing page onto the structured content fields used by its template.
    private function mapHistoryLandingSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'history_hero_banner' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('hero_text_top', 'Top Hero Text', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('hero_text_middle', 'Middle Hero Text', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('hero_text_bottom', 'Bottom Hero Text', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('sphere_caption', 'Sphere Caption', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('sphere_image', 'Sphere Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'history_about' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('card_bullet_text', 'Card Bullet Text', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('card_heading', 'Card Heading', 'text', 'text', 160),
                    new CmsSectionFieldDefinition('about_body', 'About Body', 'textarea', 'text', 2500),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('card_image', 'Card Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'history_explore' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('body_text', 'Body Text', 'textarea', 'text', 4000),
                    new CmsSectionFieldDefinition('grid_0_0_text', 'Top Left Image Caption', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('grid_0_1_text', 'Top Right Text', 'textarea', 'text', 500),
                    new CmsSectionFieldDefinition('grid_1_0_text', 'Bottom Left Text', 'textarea', 'text', 500),
                    new CmsSectionFieldDefinition('grid_1_1_text', 'Bottom Right Image Caption', 'text', 'text', 120),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('grid_0_0_image', 'Top Left Image'),
                    new CmsSectionImageFieldDefinition('grid_1_1_image', 'Bottom Right Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'history_stroll' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('subtitle', 'Subtitle', 'textarea', 'text', 1000),
                ],
                replaceStructuredPayload: true,
            ),
            'history_locations' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('viewButtonLabel', 'View Venue Button Label', 'text', 'text', 80),
                ],
                replaceStructuredPayload: false,
                formNotice: 'History venue cards and map entries use the real History events, sessions, and detail pages.',
            ),
            'history_tickets' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('intro', 'Intro Text', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('max_spots', 'Maximum Spots', 'text', 'text', 10),
                    new CmsSectionFieldDefinition('dayHeader', 'Day Column Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('dateHeader', 'Date Column Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('timeHeader', 'Time Column Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('languageHeader', 'Language Column Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('seatsHeader', 'Seats Column Label', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('maxSpotsLabel', 'Maximum Spots Label', 'text', 'text', 120),
                ],
                replaceStructuredPayload: true,
                formNotice: 'History ticket cards are driven by structured pricing and schedule data, not a single rich-text block.',
            ),
            default => null,
        };
    }

    // This maps the History detail page onto the structured content fields used by its template.
    private function mapHistoryDetailSchema(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'history_detail_hero' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('title_line1', 'Title Line 1', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('title_line2', 'Title Line 2', 'text', 'text', 120),
                ],
                replaceStructuredPayload: true,
            ),
            'history_detail_explore' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: true,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('body', 'Body Text', 'textarea', 'text', 4000),
                    new CmsSectionFieldDefinition('image_caption', 'Image Caption', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('image', 'Explore Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'history_detail_significance',
            'history_detail_relevance' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('body', 'Body Text', 'textarea', 'text', 4000),
                    new CmsSectionFieldDefinition('image_caption', 'Image Caption', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('image', 'Section Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'history_detail_location' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('body', 'Body Text', 'textarea', 'text', 2500),
                    new CmsSectionFieldDefinition('lat', 'Latitude', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('lng', 'Longitude', 'text', 'text', 40),
                    new CmsSectionFieldDefinition('zoom', 'Map Zoom', 'text', 'text', 10),
                ],
                replaceStructuredPayload: true,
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



