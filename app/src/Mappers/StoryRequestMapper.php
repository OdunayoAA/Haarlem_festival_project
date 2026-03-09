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
            heroTitle: trim((string)($postData['hero_title'] ?? '')),
            heroSubtitle: trim((string)($postData['hero_subtitle'] ?? '')),
            heroImage: $this->resolveImage($postData, $fileData, 'hero_background_image_file', 'hero_current_image'),
            aboutTitle: trim((string)($postData['about_title'] ?? '')),
            aboutParagraphOne: trim((string)($postData['about_paragraph_one'] ?? '')),
            aboutParagraphTwo: trim((string)($postData['about_paragraph_two'] ?? '')),
            aboutImage: $this->resolveImage($postData, $fileData, 'about_main_image_file', 'about_main_current_image'),
            cardsIntroTitle: trim((string)($postData['highlights_title'] ?? '')),
            cardsIntroBody: trim((string)($postData['highlights_filters_csv'] ?? '')),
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