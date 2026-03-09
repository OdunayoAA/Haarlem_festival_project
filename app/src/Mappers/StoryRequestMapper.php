<?php

namespace App\Mappers;

use App\Dto\Story\StoryCardData;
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
            cardsIntroBody: trim((string)($postData['highlights_intro_body'] ?? '')),
            highlightsFiltersLabel: trim((string)($postData['highlights_filters_label'] ?? '')),
            highlightsFiltersCsv: trim((string)($postData['highlights_filters_csv'] ?? '')),
            promoTitle: trim((string)($postData['promo_title'] ?? '')),
            promoButtonLabel: trim((string)($postData['promo_button_label'] ?? '')),
            promoButtonHref: trim((string)($postData['promo_button_href'] ?? '')),
            promoBody: trim((string)($postData['promo_body'] ?? '')),
        );
    }

    /** @return StoryCardData[] */
    // Map story cards edit form to typed card DTOs.
    public function mapCards(array $postData, array $fileData): array
    {
        $titles = $postData['card_title'] ?? [];
        $metas = $postData['card_meta'] ?? [];
        $prices = $postData['card_price'] ?? [];
        $times = $postData['card_time'] ?? [];
        $locations = $postData['card_location'] ?? [];
        $hrefs = $postData['card_href'] ?? [];
        $currentImages = $postData['card_current_image'] ?? [];

        $rowCount = max(
            is_array($titles) ? count($titles) : 0,
            is_array($metas) ? count($metas) : 0,
            is_array($prices) ? count($prices) : 0,
            is_array($times) ? count($times) : 0,
            is_array($locations) ? count($locations) : 0,
            is_array($hrefs) ? count($hrefs) : 0,
            is_array($currentImages) ? count($currentImages) : 0,
        );

        $cards = [];
        for ($index = 0; $index < $rowCount; $index++) {
            $title = trim((string)($titles[$index] ?? ''));
            $meta = trim((string)($metas[$index] ?? ''));
            $price = trim((string)($prices[$index] ?? ''));
            $time = trim((string)($times[$index] ?? ''));
            $location = trim((string)($locations[$index] ?? ''));
            $href = trim((string)($hrefs[$index] ?? ''));

            $uploadedImage = $this->resolveArrayImageUpload($fileData, 'card_image', $index);
            $currentImage = trim((string)($currentImages[$index] ?? ''));
            $image = $uploadedImage ?? ($currentImage !== '' ? $currentImage : null);

            if ($title === '' && $meta === '' && $price === '' && $time === '' && $location === '' && ($image === null || $image === '')) {
                continue;
            }

            $cards[] = new StoryCardData(
                title: $title,
                meta: $meta,
                price: $price,
                time: $time,
                location: $location,
                image: $image,
                href: $href,
            );
        }

        return $cards;
    }

    // Map detail edit form to one DTO.
    public function mapDetail(array $postData, array $fileData): StoryDetailData
    {
        return new StoryDetailData(
            backLabel: trim((string)($postData['detail_back_label'] ?? '')),
            backHref: trim((string)($postData['detail_back_href'] ?? '')),
            eventTitle: trim((string)($postData['detail_title'] ?? '')),
            heroParagraphOne: trim((string)($postData['detail_paragraph_one'] ?? '')),
            heroParagraphTwo: trim((string)($postData['detail_paragraph_two'] ?? '')),
            heroParagraphThree: trim((string)($postData['detail_paragraph_three'] ?? '')),
            heroImage: $this->resolveImage($postData, $fileData, 'detail_image_file', 'detail_current_image'),
            heroImageCaption: trim((string)($postData['detail_image_caption'] ?? '')),
            reserveLabel: trim((string)($postData['detail_reserve_label'] ?? '')),
            reserveHref: trim((string)($postData['detail_reserve_href'] ?? '')),
            leftInfoTitle: trim((string)($postData['detail_info_left_title'] ?? '')),
            leftInfoBody: trim((string)($postData['detail_info_left_body'] ?? '')),
            leftInfoNote: trim((string)($postData['detail_info_left_note'] ?? '')),
            rightInfoTitle: trim((string)($postData['detail_info_right_title'] ?? '')),
            rightInfoBody: trim((string)($postData['detail_info_right_body'] ?? '')),
            highlightsTitle: trim((string)($postData['detail_highlights_title'] ?? '')),
            highlightCard1Title: trim((string)($postData['detail_highlight_1_title'] ?? '')),
            highlightCard1Body: trim((string)($postData['detail_highlight_1_body'] ?? '')),
            highlightCard1Image: $this->resolveImage($postData, $fileData, 'detail_highlight_1_image_file', 'detail_highlight_1_current_image'),
            highlightCard2Title: trim((string)($postData['detail_highlight_2_title'] ?? '')),
            highlightCard2Body: trim((string)($postData['detail_highlight_2_body'] ?? '')),
            highlightCard2Image: $this->resolveImage($postData, $fileData, 'detail_highlight_2_image_file', 'detail_highlight_2_current_image'),
            highlightCard3Title: trim((string)($postData['detail_highlight_3_title'] ?? '')),
            highlightCard3Body: trim((string)($postData['detail_highlight_3_body'] ?? '')),
            highlightCard3Image: $this->resolveImage($postData, $fileData, 'detail_highlight_3_image_file', 'detail_highlight_3_current_image'),
            mediaLeftTitle: trim((string)($postData['detail_media_left_title'] ?? '')),
            mediaLeftImage: trim((string)($postData['detail_media_left_image'] ?? '')),
            previewTitle: trim((string)($postData['detail_preview_title'] ?? '')),
            previewMeta: trim((string)($postData['detail_preview_meta'] ?? '')),
            previewTipPrimary: trim((string)($postData['detail_preview_tip_primary'] ?? '')),
            previewTipSecondary: trim((string)($postData['detail_preview_tip_secondary'] ?? '')),
            mediaRightTitle: trim((string)($postData['detail_media_right_title'] ?? '')),
            mediaRightImage: trim((string)($postData['detail_media_right_image'] ?? '')),
            scheduleIntro: trim((string)($postData['detail_schedule_intro'] ?? '')),
            scheduleDay: trim((string)($postData['detail_schedule_day'] ?? '')),
            scheduleTime: trim((string)($postData['detail_schedule_time'] ?? '')),
            scheduleShow: trim((string)($postData['detail_schedule_show'] ?? '')),
            scheduleLang: trim((string)($postData['detail_schedule_lang'] ?? '')),
            schedulePrice: trim((string)($postData['detail_schedule_price'] ?? '')),
            scheduleNote: trim((string)($postData['detail_schedule_note'] ?? '')),
            galleryTitle: trim((string)($postData['detail_gallery_title'] ?? '')),
            galleryImage1Caption: trim((string)($postData['detail_gallery_image_1_caption'] ?? '')),
            galleryImage2Caption: trim((string)($postData['detail_gallery_image_2_caption'] ?? '')),
            galleryImage3Caption: trim((string)($postData['detail_gallery_image_3_caption'] ?? '')),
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

    // Resolve one uploaded image from a multi-file input by row index.
    private function resolveArrayImageUpload(array $fileData, string $fileInput, int $index): ?string
    {
        $files = $fileData[$fileInput] ?? null;
        if (!is_array($files) || !isset($files['error'][$index])) {
            return null;
        }

        $singleUpload = [
            'name' => (string)($files['name'][$index] ?? ''),
            'type' => (string)($files['type'][$index] ?? ''),
            'tmp_name' => (string)($files['tmp_name'][$index] ?? ''),
            'error' => (int)($files['error'][$index] ?? UPLOAD_ERR_NO_FILE),
            'size' => (int)($files['size'][$index] ?? 0),
        ];

        return $this->imageUploadService->store($singleUpload);
    }
}