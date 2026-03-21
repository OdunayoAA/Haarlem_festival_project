<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFieldDefinition;
use App\Models\Cms\CmsSectionImageFieldDefinition;
use App\Models\Cms\CmsSectionSchema;

final class CmsSectionStoryLandingSchemaMapper
{
    // Loads the Story landing schema for the selected section type when one exists.
    public function map(string $sectionType): ?CmsSectionSchema
    {
        return match ($sectionType) {
            'about_section' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: true,
                showButton: true,
                showLabelText: true,
                showSubtitle: true,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('chipLabel', 'Chip Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('body', 'Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphOne', 'Paragraph One', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('paragraphTwo', 'Paragraph Two', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('mainImageCaption', 'Main Image Caption', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('imageAlt', 'Main Image Alt Text', 'text', 'text', 255),
                ],
            ),
            'story_info' => new CmsSectionSchema(
                showTitle: false,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('expectTitle', 'What To Expect Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('expectBody', 'What To Expect Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('budgetTitle', 'Budget Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('budgetBody', 'Budget Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('buttonLabel', 'Schedule Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('buttonHref', 'Schedule Button URL', 'text', 'url', 255),
                    new CmsSectionFieldDefinition('galleryImage1Alt', 'Gallery Image 1 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage2Alt', 'Gallery Image 2 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage3Alt', 'Gallery Image 3 Alt Text', 'text', 'text', 255),
                    new CmsSectionFieldDefinition('galleryImage4Alt', 'Gallery Image 4 Alt Text', 'text', 'text', 255),
                ],
                imageFields: [
                    new CmsSectionImageFieldDefinition('galleryImage1', 'Gallery Image 1'),
                    new CmsSectionImageFieldDefinition('galleryImage2', 'Gallery Image 2'),
                    new CmsSectionImageFieldDefinition('galleryImage3', 'Gallery Image 3'),
                    new CmsSectionImageFieldDefinition('galleryImage4', 'Gallery Image 4'),
                ],
            ),
            'story_cards' => new CmsSectionSchema(
                showTitle: true,
                showContent: false,
                showImageUpload: false,
                showButton: false,
                showLabelText: false,
                showSubtitle: false,
                preserveRawContent: false,
                fields: [
                    new CmsSectionFieldDefinition('introBody', 'Intro Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('filtersLabel', 'Filters Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('filtersCsv', 'Filters (comma separated)', 'text', 'text', 500),
                    new CmsSectionFieldDefinition('promoTitle', 'Promo Title', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('promoBody', 'Promo Body', 'textarea', 'text', 2000),
                    new CmsSectionFieldDefinition('promoButtonLabel', 'Promo Button Label', 'text', 'text', 120),
                    new CmsSectionFieldDefinition('promoButtonHref', 'Promo Button URL', 'text', 'url', 255),
                ],
            ),
            default => null,
        };
    }
}