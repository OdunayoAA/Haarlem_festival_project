<?php

namespace App\Mappers;

use App\Dto\Story\StoryDetailData;
use App\Dto\Story\StoryHomepageData;
use App\Services\ImageUploadService;

final class StoryRequestMapper
{
    // Inject upload service.
    public function __construct(private ImageUploadService $imageUploadService) {}

    // Read form mode from request.
    public function mode(array $postData): string
    {
        return trim((string)($postData['form_mode'] ?? ''));
    }

    // Map homepage edit form to one DTO.
    public function mapHomepage(array $postData, array $fileData): StoryHomepageData
    {
        return new StoryHomepageData(
            heroEyebrow: trim((string)($postData['hero_eyebrow'] ?? '')),
            heroTitle: trim((string)($postData['hero_title'] ?? '')),
            heroSubline: trim((string)($postData['hero_subline'] ?? '')),
            heroSubtitle: trim((string)($postData['hero_subtitle'] ?? '')),
            heroImage: $this->resolveImage($postData, $fileData, 'hero_background_image_file', 'hero_current_image'),
            aboutChipLabel: trim((string)($postData['about_chip_label'] ?? '')),
            aboutTitle: trim((string)($postData['about_title'] ?? '')),
            aboutParagraphOne: trim((string)($postData['about_paragraph_one'] ?? '')),
            aboutParagraphTwo: trim((string)($postData['about_paragraph_two'] ?? '')),
            aboutImage: $this->resolveImage($postData, $fileData, 'about_main_image_file', 'about_main_current_image'),
            aboutMainImageCaption: trim((string)($postData['about_main_image_caption'] ?? '')),
            aboutButtonLabel: trim((string)($postData['about_button_label'] ?? '')),
            aboutButtonHref: trim((string)($postData['about_button_href'] ?? '')),
            aboutSecondaryButtonLabel: trim((string)($postData['about_secondary_button_label'] ?? '')),
            aboutSecondaryButtonHref: trim((string)($postData['about_secondary_button_href'] ?? '')),
            aboutGalleryImage1: $this->resolveImage($postData, $fileData, 'about_gallery_image_1_file', 'about_gallery_image_1_current'),
            aboutGalleryImage2: $this->resolveImage($postData, $fileData, 'about_gallery_image_2_file', 'about_gallery_image_2_current'),
            aboutGalleryImage3: $this->resolveImage($postData, $fileData, 'about_gallery_image_3_file', 'about_gallery_image_3_current'),
            aboutGalleryImage4: $this->resolveImage($postData, $fileData, 'about_gallery_image_4_file', 'about_gallery_image_4_current'),
            aboutExpectTitle: trim((string)($postData['about_expect_title'] ?? '')),
            aboutExpectBody: trim((string)($postData['about_expect_body'] ?? '')),
            aboutBudgetTitle: trim((string)($postData['about_budget_title'] ?? '')),
            aboutBudgetBody: trim((string)($postData['about_budget_body'] ?? '')),
            cardsIntroTitle: trim((string)($postData['highlights_title'] ?? '')),
            cardsIntroBody: trim((string)($postData['highlights_filters_csv'] ?? '')),
            highlightsFiltersLabel: trim((string)($postData['highlights_filters_label'] ?? '')),
            highlightsFiltersCsv: trim((string)($postData['highlights_filters_csv'] ?? '')),
            promoTitle: trim((string)($postData['promo_title'] ?? '')),
            promoButtonLabel: trim((string)($postData['promo_button_label'] ?? '')),
            promoButtonHref: trim((string)($postData['promo_button_href'] ?? '')),
            promoBody: trim((string)($postData['promo_body'] ?? '')),
        );
    }

    // Map detail edit form to one DTO.
    public function mapDetail(array $postData, array $fileData): StoryDetailData
    {
        return new StoryDetailData(
            eventTitle: trim((string)($postData['detail_title'] ?? '')),
            eventDescription: trim((string)($postData['detail_paragraph_one'] ?? '')),
            heroImage: $this->resolveImage($postData, $fileData, 'detail_image_file', 'detail_current_image'),
            aboutParagraphTwo: trim((string)($postData['detail_paragraph_two'] ?? '')),
            aboutParagraphThree: trim((string)($postData['detail_paragraph_three'] ?? '')),
            sessionsTitle: trim((string)($postData['detail_info_right_title'] ?? '')),
            sessionsBody: trim((string)($postData['detail_info_right_body'] ?? '')),
            pricingTitle: trim((string)($postData['detail_info_left_title'] ?? '')),
            pricingBody: trim((string)($postData['detail_info_left_body'] ?? '')),
            pricingNote: trim((string)($postData['detail_info_left_note'] ?? '')),
            galleryTitle: trim((string)($postData['detail_gallery_title'] ?? '')),
        );
    }

    // Prefer uploaded image and fallback to current image field.
    private function resolveImage(array $postData, array $fileData, string $fileInput, string $currentField): ?string
    {
        $storedImage = $this->imageUploadService->store($fileData[$fileInput] ?? null);
        if ($storedImage !== null) {
            return $storedImage;
        }

        $current = trim((string)($postData[$currentField] ?? ''));
        return $current !== '' ? $current : null;
    }
}
