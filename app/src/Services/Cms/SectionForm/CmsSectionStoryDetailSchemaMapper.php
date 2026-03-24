<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionImageFieldDefinition;
use App\Models\Cms\CmsSectionSchema;

final class CmsSectionStoryDetailSchemaMapper
{
    // Loads the Story detail schema for the selected section type when one exists.
    public function map(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'hero' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: true,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('backLabel', 'Back Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('backHref', 'Back URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('paragraphOne', 'Paragraph One', 'textarea', 'html', 2000),
                    new CmsSectionFieldDefinition('paragraphTwo', 'Paragraph Two', 'textarea', 'html', 2000),
                    new CmsSectionFieldDefinition('paragraphThree', 'Paragraph Three', 'textarea', 'html', 2000),
                    new CmsSectionFieldDefinition('imageCaption', 'Hero Image Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('reserveLabel', 'Reserve Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('reserveHref', 'Reserve Button URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('imageAlt', 'Hero Image Alt Text', 'text', 'text', 255),
                ],
                replaceStructuredPayload: true,
            ),
            'story_info_panels' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('leftInfoTitle', 'Left Info Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('leftInfoBody', 'Left Info Body', 'textarea', 'html', 2000),
                    new CmsSectionFieldDefinition('leftInfoNote', 'Left Info Note', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('rightInfoTitle', 'Right Info Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('rightInfoBody', 'Right Info Body', 'textarea', 'html', 2000),
                ],
                replaceStructuredPayload: true,
            ),
            'story_highlights' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('highlightsTitle', 'Highlights Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight1Title', 'Highlight 1 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight1Body', 'Highlight 1 Body', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('highlight2Title', 'Highlight 2 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight2Body', 'Highlight 2 Body', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('highlight3Title', 'Highlight 3 Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('highlight3Body', 'Highlight 3 Body', 'textarea', 'html', 1000),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('highlight1Image', 'Highlight 1 Image'),
                    new CmsSectionImageFieldDefinition('highlight2Image', 'Highlight 2 Image'),
                    new CmsSectionImageFieldDefinition('highlight3Image', 'Highlight 3 Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'story_media_schedule' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('mediaLeftTitle', 'Left Media Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaLeftImageAlt', 'Left Media Image Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTitle', 'Preview Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('previewMeta', 'Preview Meta', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTipPrimary', 'Preview Tip Title', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('previewTipSecondary', 'Preview Tip Body', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('previewPlayLabel', 'Preview Play Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaRightTitle', 'Right Media Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('mediaRightImageAlt', 'Right Media Image Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('scheduleIntro', 'Schedule Intro', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('scheduleNote', 'Schedule Note', 'textarea', 'html', 1000),
                    new CmsSectionFieldDefinition('scheduleDayLabel', 'Schedule Day Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleTimeLabel', 'Schedule Time Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleShowLabel', 'Schedule Show Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleLanguageLabel', 'Schedule Language Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('schedulePriceLabel', 'Schedule Price Label', 'text', 'text', 60),
                    new CmsSectionFieldDefinition('scheduleActionLabel', 'Schedule Action Label', 'text', 'text', 60),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('mediaLeftImage', 'Left Media Image'),
                    new CmsSectionImageFieldDefinition('mediaRightImage', 'Right Media Image'),
                ],
                replaceStructuredPayload: true,
            ),
            'gallery' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('galleryImage1Caption', 'Gallery Image 1 Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage2Caption', 'Gallery Image 2 Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage3Caption', 'Gallery Image 3 Caption', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('galleryImage1', 'Gallery Image 1'),
                    new CmsSectionImageFieldDefinition('galleryImage2', 'Gallery Image 2'),
                    new CmsSectionImageFieldDefinition('galleryImage3', 'Gallery Image 3'),
                ],
                replaceStructuredPayload: true,
            ),
            default => null,
        };
    }
}