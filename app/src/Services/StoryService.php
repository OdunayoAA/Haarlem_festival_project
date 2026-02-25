<?php

namespace App\Services;

use App\Repository\IStoryRepository;
use App\Repository\StoryRepository;

final class StoryService implements IStoryService
{
    public static function createDefault(): self
    {
        return new self(new StoryRepository());
    }

    public function __construct(private IStoryRepository $storyRepository) {}

    public function getStoryContent(): array
    {
        $this->ensureDetailDefaults();

        $page = $this->storyRepository->getStoryPage();
        $sections = [];

        foreach ($this->storyRepository->getStorySections() as $section) {
            $fieldValues = [];

            foreach ($this->storyRepository->getSectionFields((int)$section->id) as $field) {
                $fieldValues[$field->field_key] = $this->resolveFieldValue($field);
            }

            $sections[$section->section_key] = [
                'section' => $section,
                'fields' => $fieldValues,
            ];
        }

        return [
            'page' => $page,
            'sections' => $sections,
        ];
    }

    private function ensureDetailDefaults(): void
    {
        $defaultHighlightCardsJson = json_encode([
            [
                'title' => 'Pooh and the Honey Tree',
                'body' => "Pooh's honey craving becomes a sticky beehive adventure, but his clever plan goes hilariously off-track.",
                'image' => '/assets/media/festival_food.jpg',
            ],
            [
                'title' => 'Winnie The Ice Man',
                'body' => 'Just like the Icelandic bears, Winnie the Bear brings his icy self into the performance with jokes and winter weather.',
                'image' => '/assets/media/festival_kids.jpg',
            ],
            [
                'title' => "Eeyore's Lost Tail",
                'body' => "When Eeyore's tail disappears, the Hundred Acre Wood team up to find it.",
                'image' => '/assets/media/festival_team.jpg',
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';

        $defaultGalleryImagesJson = json_encode([
            ['image' => '/assets/media/festival_food.jpg', 'caption' => 'Pooh on a bridge'],
            ['image' => '/assets/media/festival_kids.jpg', 'caption' => 'Pooh performing on stage'],
            ['image' => '/assets/media/festival_team.jpg', 'caption' => 'Pooh & friends after show'],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';

        $defaultFields = [
            ['section' => 'detail_top', 'field' => 'back_label', 'label' => 'Detail back label', 'value' => 'Back'],
            ['section' => 'detail_top', 'field' => 'back_href', 'label' => 'Detail back href', 'value' => '/events/stories'],
            ['section' => 'detail_top', 'field' => 'title', 'label' => 'Detail hero title', 'value' => 'Winnie the Pooh – Hundred Acre Tales'],
            ['section' => 'detail_top', 'field' => 'paragraph_one', 'label' => 'Detail paragraph one', 'value' => "Winnie the Pooh brings a beloved classic to Haarlem: A.A. Milne's gentle bear from the Hundred Acre Wood. With Christopher Robin by, the woods feel safe and full of wonder."],
            ['section' => 'detail_top', 'field' => 'paragraph_two', 'label' => 'Detail paragraph two', 'value' => 'In this family performance, Pooh, Piglet, Eeyore and Tigger guide the audience through small adventures full of warmth, simple humor and honey-sweet surprises.'],
            ['section' => 'detail_top', 'field' => 'paragraph_three', 'label' => 'Detail paragraph three', 'value' => 'Children follow the playful voices, songs and cozy moments, while adults notice the quiet themes of friendship, patience and finding courage in everyday worries.'],
            ['section' => 'detail_top', 'field' => 'image_url', 'label' => 'Detail hero image URL', 'value' => '/assets/media/festival_hero.jpg'],
            ['section' => 'detail_top', 'field' => 'image_caption', 'label' => 'Detail hero image caption', 'value' => 'Pooh performing'],
            ['section' => 'detail_top', 'field' => 'reserve_label', 'label' => 'Detail reserve button label', 'value' => 'Reserve your seat'],
            ['section' => 'detail_top', 'field' => 'reserve_href', 'label' => 'Detail reserve button href', 'value' => '/events/stories'],

            ['section' => 'detail_info_left', 'field' => 'title', 'label' => 'Detail left info title', 'value' => 'Tickets & More Informations'],
            ['section' => 'detail_info_left', 'field' => 'body', 'label' => 'Detail left info body', 'value' => "Language: Dutch\nTicket price: €6 per person.\nPeople with the HaarlemPas get 25% discount on Stories in Haarlem events.\nBest for age 4+ children can easily follow the show and enjoy the curated atmosphere.\nLocation: Verhalenhuis Haarlem, van Egmondstraat 7, Haarlem-Noord\nArrive 10–15 minutes early to settle in and choose a good seat."],
            ['section' => 'detail_info_left', 'field' => 'note', 'label' => 'Detail left info note', 'value' => 'Reservation is recommended choose a time slot in the schedule below.'],

            ['section' => 'detail_info_right', 'field' => 'title', 'label' => 'Detail right info title', 'value' => 'Career Highlights'],
            ['section' => 'detail_info_right', 'field' => 'body', 'label' => 'Detail right info body', 'value' => "Debuted in Milne's Winnie-the-Pooh (1926) and quickly became a beloved classic of children's literature.\nReached a truly global audience: translated into 50+ languages.\nA storybook legend brought to life for stage audiences.\nFrequently used in school and early-learning settings to support language, listening and imagination."],

            ['section' => 'detail_general', 'field' => 'highlights_title', 'label' => 'Detail highlights title', 'value' => 'Story Highlights'],
            ['section' => 'detail_general', 'field' => 'gallery_title', 'label' => 'Detail gallery title', 'value' => 'Gallery'],

            ['section' => 'detail_media', 'field' => 'left_image_url', 'label' => 'Detail media left image', 'value' => '/assets/media/festival_music.jpg'],
            ['section' => 'detail_media', 'field' => 'left_image_caption', 'label' => 'Detail media left caption', 'value' => 'Listen to a preview from previous show'],
            ['section' => 'detail_media', 'field' => 'right_image_url', 'label' => 'Detail media right image', 'value' => '/assets/media/festival_city.jpg'],
            ['section' => 'detail_media', 'field' => 'right_image_caption', 'label' => 'Detail media right caption', 'value' => 'Schedule during the festival'],
            ['section' => 'detail_media', 'field' => 'preview_title', 'label' => 'Detail preview title', 'value' => 'Winnie De Pooh ground breaking Performance'],
            ['section' => 'detail_media', 'field' => 'preview_meta', 'label' => 'Detail preview meta', 'value' => '30 seconds • Family-friendly • Great for first-time listeners'],
            ['section' => 'detail_media', 'field' => 'preview_tip_primary', 'label' => 'Detail preview tip primary', 'value' => 'Ready to book?'],
            ['section' => 'detail_media', 'field' => 'preview_tip_secondary', 'label' => 'Detail preview tip secondary', 'value' => 'Open the schedule and reserve seats for your preferred language.'],
            ['section' => 'detail_media', 'field' => 'schedule_intro', 'label' => 'Detail schedule intro', 'value' => 'Winnie de Pooh (4+) • Verhalenhuis Haarlem • Dutch (NL) • €6'],
            ['section' => 'detail_media', 'field' => 'schedule_day', 'label' => 'Detail schedule day', 'value' => 'THU'],
            ['section' => 'detail_media', 'field' => 'schedule_time', 'label' => 'Detail schedule time', 'value' => '16:00–17:00'],
            ['section' => 'detail_media', 'field' => 'schedule_show', 'label' => 'Detail schedule show', 'value' => 'Winnie de Pooh (4+) — Verhalenhuis'],
            ['section' => 'detail_media', 'field' => 'schedule_lang', 'label' => 'Detail schedule language', 'value' => 'NL'],
            ['section' => 'detail_media', 'field' => 'schedule_price', 'label' => 'Detail schedule price', 'value' => '€6 p.p'],
            ['section' => 'detail_media', 'field' => 'schedule_note', 'label' => 'Detail schedule note', 'value' => "This performance is designed for families: toddlers, school-age children and adults can enjoy it together.\nStories are lively but not scary; if your child is around 5 years or older they'll follow everything easily."],

            ['section' => 'detail_highlights', 'field' => 'cards_json', 'label' => 'Detail highlight cards JSON', 'value' => $defaultHighlightCardsJson],
            ['section' => 'detail_gallery', 'field' => 'images_json', 'label' => 'Detail gallery images JSON', 'value' => $defaultGalleryImagesJson],
        ];

        foreach ($defaultFields as $field) {
            $this->storyRepository->ensureTextFieldDefault(
                (string)$field['section'],
                (string)$field['field'],
                (string)$field['label'],
                (string)$field['value']
            );
        }
    }

    public function updateTextField(string $sectionKey, string $fieldKey, string $fieldValue, ?string $fieldLabel = null): void
    {
        $normalizedSectionKey = trim($sectionKey);
        $normalizedFieldKey = trim($fieldKey);
        $normalizedFieldValue = trim($fieldValue);
        $normalizedFieldLabel = $fieldLabel !== null ? trim($fieldLabel) : null;

        if ($normalizedSectionKey === '' || $normalizedFieldKey === '') {
            throw new \Exception('Section key and field key are required');
        }

        $this->storyRepository->upsertTextField(
            $normalizedSectionKey,
            $normalizedFieldKey,
            $normalizedFieldLabel,
            $normalizedFieldValue
        );
    }

    public function updateStoryCards(array $postData, array $fileData): void
    {
        $titles = $postData['card_title'] ?? [];
        $metaValues = $postData['card_meta'] ?? [];
        $priceValues = $postData['card_price'] ?? [];
        $timeValues = $postData['card_time'] ?? [];
        $locationValues = $postData['card_location'] ?? [];
        $hrefValues = $postData['card_href'] ?? [];
        $currentImages = $postData['card_current_image'] ?? [];
        $uploadedImages = $fileData['card_image'] ?? null;

        if (!is_array($titles) || !is_array($metaValues) || !is_array($priceValues) || !is_array($timeValues) || !is_array($locationValues) || !is_array($hrefValues) || !is_array($currentImages)) {
            throw new \Exception('Invalid story cards payload');
        }

        $rowCount = max(
            count($titles),
            count($metaValues),
            count($priceValues),
            count($timeValues),
            count($locationValues),
            count($hrefValues),
            count($currentImages)
        );

        $storyCards = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $title = trim((string)($titles[$index] ?? ''));
            $meta = trim((string)($metaValues[$index] ?? ''));
            $price = trim((string)($priceValues[$index] ?? ''));
            $time = trim((string)($timeValues[$index] ?? ''));
            $location = trim((string)($locationValues[$index] ?? ''));
            $href = trim((string)($hrefValues[$index] ?? '/events/stories/detail'));
            $currentImage = trim((string)($currentImages[$index] ?? ''));

            $uploadedImagePath = $this->storeCardImageUpload($uploadedImages, $index);
            $imagePath = $uploadedImagePath ?? $currentImage;

            $isCompletelyEmpty = $title === ''
                && $meta === ''
                && $price === ''
                && $time === ''
                && $location === ''
                && $imagePath === '';

            if ($isCompletelyEmpty) {
                continue;
            }

            if ($title === '') {
                $title = 'Story card';
            }

            if ($href === '') {
                $href = '/events/stories/detail';
            }

            $storyCards[] = [
                'title' => $title,
                'meta' => $meta,
                'price' => $price,
                'time' => $time,
                'location' => $location,
                'image' => $imagePath,
                'href' => $href,
            ];
        }

        $cardsJson = json_encode($storyCards, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($cardsJson === false) {
            throw new \Exception('Unable to encode story cards');
        }

        $this->storyRepository->upsertTextField('highlights', 'cards_json', 'Story cards JSON', $cardsJson);
    }

    public function updateDetailContent(array $postData, array $fileData): void
    {
        $fieldMap = [
            ['input' => 'detail_back_label', 'section' => 'detail_top', 'field' => 'back_label', 'label' => 'Detail back label'],
            ['input' => 'detail_back_href', 'section' => 'detail_top', 'field' => 'back_href', 'label' => 'Detail back href'],
            ['input' => 'detail_title', 'section' => 'detail_top', 'field' => 'title', 'label' => 'Detail hero title'],
            ['input' => 'detail_paragraph_one', 'section' => 'detail_top', 'field' => 'paragraph_one', 'label' => 'Detail paragraph one'],
            ['input' => 'detail_paragraph_two', 'section' => 'detail_top', 'field' => 'paragraph_two', 'label' => 'Detail paragraph two'],
            ['input' => 'detail_paragraph_three', 'section' => 'detail_top', 'field' => 'paragraph_three', 'label' => 'Detail paragraph three'],
            ['input' => 'detail_image_url', 'section' => 'detail_top', 'field' => 'image_url', 'label' => 'Detail hero image URL'],
            ['input' => 'detail_image_caption', 'section' => 'detail_top', 'field' => 'image_caption', 'label' => 'Detail hero image caption'],
            ['input' => 'detail_reserve_label', 'section' => 'detail_top', 'field' => 'reserve_label', 'label' => 'Detail reserve button label'],
            ['input' => 'detail_reserve_href', 'section' => 'detail_top', 'field' => 'reserve_href', 'label' => 'Detail reserve button href'],
            ['input' => 'detail_info_left_title', 'section' => 'detail_info_left', 'field' => 'title', 'label' => 'Detail left info title'],
            ['input' => 'detail_info_left_body', 'section' => 'detail_info_left', 'field' => 'body', 'label' => 'Detail left info body'],
            ['input' => 'detail_info_left_note', 'section' => 'detail_info_left', 'field' => 'note', 'label' => 'Detail left info note'],
            ['input' => 'detail_info_right_title', 'section' => 'detail_info_right', 'field' => 'title', 'label' => 'Detail right info title'],
            ['input' => 'detail_info_right_body', 'section' => 'detail_info_right', 'field' => 'body', 'label' => 'Detail right info body'],
            ['input' => 'detail_highlights_title', 'section' => 'detail_general', 'field' => 'highlights_title', 'label' => 'Detail highlights title'],
            ['input' => 'detail_media_left_image', 'section' => 'detail_media', 'field' => 'left_image_url', 'label' => 'Detail media left image'],
            ['input' => 'detail_media_left_caption', 'section' => 'detail_media', 'field' => 'left_image_caption', 'label' => 'Detail media left caption'],
            ['input' => 'detail_media_right_image', 'section' => 'detail_media', 'field' => 'right_image_url', 'label' => 'Detail media right image'],
            ['input' => 'detail_media_right_caption', 'section' => 'detail_media', 'field' => 'right_image_caption', 'label' => 'Detail media right caption'],
            ['input' => 'detail_preview_title', 'section' => 'detail_media', 'field' => 'preview_title', 'label' => 'Detail preview title'],
            ['input' => 'detail_preview_meta', 'section' => 'detail_media', 'field' => 'preview_meta', 'label' => 'Detail preview meta'],
            ['input' => 'detail_preview_tip_primary', 'section' => 'detail_media', 'field' => 'preview_tip_primary', 'label' => 'Detail preview tip primary'],
            ['input' => 'detail_preview_tip_secondary', 'section' => 'detail_media', 'field' => 'preview_tip_secondary', 'label' => 'Detail preview tip secondary'],
            ['input' => 'detail_schedule_intro', 'section' => 'detail_media', 'field' => 'schedule_intro', 'label' => 'Detail schedule intro'],
            ['input' => 'detail_schedule_day', 'section' => 'detail_media', 'field' => 'schedule_day', 'label' => 'Detail schedule day'],
            ['input' => 'detail_schedule_time', 'section' => 'detail_media', 'field' => 'schedule_time', 'label' => 'Detail schedule time'],
            ['input' => 'detail_schedule_show', 'section' => 'detail_media', 'field' => 'schedule_show', 'label' => 'Detail schedule show'],
            ['input' => 'detail_schedule_lang', 'section' => 'detail_media', 'field' => 'schedule_lang', 'label' => 'Detail schedule language'],
            ['input' => 'detail_schedule_price', 'section' => 'detail_media', 'field' => 'schedule_price', 'label' => 'Detail schedule price'],
            ['input' => 'detail_schedule_note', 'section' => 'detail_media', 'field' => 'schedule_note', 'label' => 'Detail schedule note'],
            ['input' => 'detail_gallery_title', 'section' => 'detail_general', 'field' => 'gallery_title', 'label' => 'Detail gallery title'],
        ];

        foreach ($fieldMap as $mapping) {
            $value = isset($postData[$mapping['input']]) ? trim((string)$postData[$mapping['input']]) : '';
            $this->storyRepository->upsertTextField($mapping['section'], $mapping['field'], $mapping['label'], $value);
        }

        $detailImageUpload = $this->storeSingleImageUpload($fileData['detail_image_file'] ?? null);
        if ($detailImageUpload !== null) {
            $this->storyRepository->upsertTextField('detail_top', 'image_url', 'Detail hero image URL', $detailImageUpload);
        }

        $detailMediaLeftUpload = $this->storeSingleImageUpload($fileData['detail_media_left_image_file'] ?? null);
        if ($detailMediaLeftUpload !== null) {
            $this->storyRepository->upsertTextField('detail_media', 'left_image_url', 'Detail media left image', $detailMediaLeftUpload);
        }

        $detailMediaRightUpload = $this->storeSingleImageUpload($fileData['detail_media_right_image_file'] ?? null);
        if ($detailMediaRightUpload !== null) {
            $this->storyRepository->upsertTextField('detail_media', 'right_image_url', 'Detail media right image', $detailMediaRightUpload);
        }
    }

    public function updateDetailHighlights(array $postData, array $fileData): void
    {
        $titles = $postData['detail_highlight_title'] ?? [];
        $bodies = $postData['detail_highlight_body'] ?? [];
        $images = $postData['detail_highlight_image'] ?? [];
        $uploadedImages = $fileData['detail_highlight_image_file'] ?? null;

        if (!is_array($titles) || !is_array($bodies) || !is_array($images)) {
            throw new \Exception('Invalid detail highlights payload');
        }

        $rowCount = max(count($titles), count($bodies), count($images));
        $cards = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $title = trim((string)($titles[$index] ?? ''));
            $body = trim((string)($bodies[$index] ?? ''));
            $image = trim((string)($images[$index] ?? ''));

            $uploadedImagePath = $this->storeMultiImageUpload($uploadedImages, $index);
            if ($uploadedImagePath !== null) {
                $image = $uploadedImagePath;
            }

            if ($title === '' && $body === '' && $image === '') {
                continue;
            }

            if ($title === '') {
                $title = 'Story highlight';
            }

            $cards[] = [
                'title' => $title,
                'body' => $body,
                'image' => $image,
            ];
        }

        $cardsJson = json_encode($cards, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($cardsJson === false) {
            throw new \Exception('Unable to encode detail highlight cards');
        }

        $this->storyRepository->upsertTextField('detail_highlights', 'cards_json', 'Detail highlight cards JSON', $cardsJson);
    }

    public function updateDetailGallery(array $postData, array $fileData): void
    {
        $images = $postData['detail_gallery_image'] ?? [];
        $captions = $postData['detail_gallery_caption'] ?? [];
        $uploadedImages = $fileData['detail_gallery_image_file'] ?? null;

        if (!is_array($images) || !is_array($captions)) {
            throw new \Exception('Invalid detail gallery payload');
        }

        $rowCount = max(count($images), count($captions));
        $galleryItems = [];

        for ($index = 0; $index < $rowCount; $index++) {
            $image = trim((string)($images[$index] ?? ''));
            $caption = trim((string)($captions[$index] ?? ''));

            $uploadedImagePath = $this->storeMultiImageUpload($uploadedImages, $index);
            if ($uploadedImagePath !== null) {
                $image = $uploadedImagePath;
            }

            if ($image === '') {
                continue;
            }

            $galleryItems[] = [
                'image' => $image,
                'caption' => $caption,
            ];
        }

        $galleryJson = json_encode($galleryItems, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if ($galleryJson === false) {
            throw new \Exception('Unable to encode detail gallery items');
        }

        $this->storyRepository->upsertTextField('detail_gallery', 'images_json', 'Detail gallery images JSON', $galleryJson);
    }

    private function resolveFieldValue(object $field): mixed
    {
        return match ($field->field_type) {
            'number' => $field->number_value,
            'boolean' => $field->boolean_value,
            'media' => $field->media_id ? $this->storyRepository->findMediaPathById((int)$field->media_id) : null,
            default => $field->text_value,
        };
    }

    private function storeCardImageUpload(mixed $multiUpload, int $index): ?string
    {
        return $this->storeMultiImageUpload($multiUpload, $index);
    }

    private function storeMultiImageUpload(mixed $multiUpload, int $index): ?string
    {
        if (!is_array($multiUpload)) {
            return null;
        }

        $uploadError = (int)($multiUpload['error'][$index] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new \Exception('Card image upload failed');
        }

        $sizeInBytes = (int)($multiUpload['size'][$index] ?? 0);
        if ($sizeInBytes > 3_000_000) {
            throw new \Exception('Card image too large (max 3MB)');
        }

        $temporaryPath = (string)($multiUpload['tmp_name'][$index] ?? '');
        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new \Exception('Invalid card image upload');
        }

        $mimeType = mime_content_type($temporaryPath) ?: '';
        $extensionByMimeType = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $fileExtension = $extensionByMimeType[$mimeType] ?? null;
        if ($fileExtension === null) {
            throw new \Exception('Only JPG/PNG/WEBP allowed for card images');
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($temporaryPath, $targetPath)) {
            throw new \Exception('Failed to store card image');
        }

        return '/uploads/' . $fileName;
    }

    private function storeSingleImageUpload(mixed $singleUpload): ?string
    {
        if (!is_array($singleUpload)) {
            return null;
        }

        $uploadError = (int)($singleUpload['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new \Exception('Image upload failed');
        }

        $sizeInBytes = (int)($singleUpload['size'] ?? 0);
        if ($sizeInBytes > 3_000_000) {
            throw new \Exception('Image too large (max 3MB)');
        }

        $temporaryPath = (string)($singleUpload['tmp_name'] ?? '');
        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new \Exception('Invalid image upload');
        }

        $mimeType = mime_content_type($temporaryPath) ?: '';
        $extensionByMimeType = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $fileExtension = $extensionByMimeType[$mimeType] ?? null;
        if ($fileExtension === null) {
            throw new \Exception('Only JPG/PNG/WEBP allowed for images');
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($temporaryPath, $targetPath)) {
            throw new \Exception('Failed to store image');
        }

        return '/uploads/' . $fileName;
    }
}
