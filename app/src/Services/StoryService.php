<?php

namespace App\Services;

use App\Factory\StoryUpdatePayloadFactory;
use App\Models\Story;
use App\Dto\StoryUpdatePayload;
use App\Dto\StoryUpload;
use App\Repository\IStoryRepository;
use App\Repository\StoryRepository;

final class StoryService implements IStoryService
{
    // static factory method to create the service with default dependencies
    // (used for quick instantiation)
    public static function createDefault(): self
    {
        return new self(new StoryRepository(), new StoryUpdatePayloadFactory());
    }

    // constructor to inject repository and factory dependencies
    public function __construct(
        private IStoryRepository $storyRepository,
        private StoryUpdatePayloadFactory $storyUpdatePayloadFactory,
    ) {}

    // get all story content (sections, fields, values)
    public function getStoryContent(): Story
    {
        $page = $this->storyRepository->getStoryPage();
        $sections = $this->loadStorySections();

        if (!$this->hasMappedStoryData($sections)) {
            $this->ensureDetailDefaults();
            $sections = $this->loadStorySections();
        }

        return new Story($page, $sections);
    }

    /**
     * @return array<string,array{section:mixed,fields:array<string,mixed>}>
     */
    private function loadStorySections(): array
    {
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

        return $sections;
    }

    /**
     * @param array<string,array{section:mixed,fields:array<string,mixed>}> $sections
     */
    private function hasMappedStoryData(array $sections): bool
    {
        $expectedKeys = ['hero', 'about', 'highlights', 'promo'];

        foreach ($expectedKeys as $expectedKey) {
            if (!isset($sections[$expectedKey])) {
                return false;
            }

            if (($sections[$expectedKey]['fields'] ?? []) === []) {
                return false;
            }
        }

        return true;
    }

    // ensure all default detail fields exist in the DB (runs before fetching story)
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

    // update story content based on payload type
    public function update(StoryUpdatePayload $payload): void
    {
        if ($payload->type === StoryUpdatePayload::TYPE_TEXT_FIELD) {
            $this->updateTextField($payload);
            return;
        }

        if ($payload->type === StoryUpdatePayload::TYPE_HOMEPAGE_CARDS) {
            $this->updateStoryCards($payload);
            return;
        }

        if ($payload->type === StoryUpdatePayload::TYPE_HOMEPAGE_CONTENT) {
            $this->updateHomepageContent($payload);
            return;
        }

        if ($payload->type === StoryUpdatePayload::TYPE_DETAIL_CONTENT) {
            $this->updateDetailContent($payload);
            return;
        }

        if ($payload->type === StoryUpdatePayload::TYPE_DETAIL_HIGHLIGHTS) {
            $this->updateDetailHighlights($payload);
            return;
        }

        if ($payload->type === StoryUpdatePayload::TYPE_DETAIL_GALLERY) {
            $this->updateDetailGallery($payload);
            return;
        }

        throw new \Exception('Unknown story update type');
    }

    // update story content from raw request data (maps to payload, then updates)
    public function updateFromRequest(array $postData, array $fileData): void
    {
        $payload = $this->storyUpdatePayloadFactory->createFromRequest($postData, $fileData);
        $this->update($payload);
    }

    // update a single text field in the story
    private function updateTextField(StoryUpdatePayload $payload): void
    {
        $normalizedSectionKey = trim((string)($payload->sectionKey ?? ''));
        $normalizedFieldKey = trim((string)($payload->fieldKey ?? ''));
        $normalizedFieldValue = trim((string)($payload->value ?? ''));
        $normalizedFieldLabel = $payload->fieldLabel !== null ? trim($payload->fieldLabel) : null;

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

    // update the story cards (homepage highlights)
    private function updateStoryCards(StoryUpdatePayload $payload): void
    {
        $storyCards = [];

        foreach ($payload->cards as $cardUpdate) {
            $title = trim((string)($cardUpdate['title'] ?? ''));
            $meta = trim((string)($cardUpdate['meta'] ?? ''));
            $price = trim((string)($cardUpdate['price'] ?? ''));
            $time = trim((string)($cardUpdate['time'] ?? ''));
            $location = trim((string)($cardUpdate['location'] ?? ''));
            $href = trim((string)($cardUpdate['href'] ?? ''));
            $currentImage = trim((string)($cardUpdate['image'] ?? ''));

            $uploadedImagePath = $this->storeCardUpload($this->resolveUpload($payload, $cardUpdate['uploadKey'] ?? null));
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

    // update homepage content fields and images
    private function updateHomepageContent(StoryUpdatePayload $payload): void
    {
        foreach ($payload->fields as $fieldUpdate) {
            $this->storyRepository->upsertTextField(
                (string)($fieldUpdate['sectionKey'] ?? ''),
                (string)($fieldUpdate['fieldKey'] ?? ''),
                (string)($fieldUpdate['fieldLabel'] ?? ''),
                trim((string)($fieldUpdate['value'] ?? ''))
            );
        }

        $heroBackgroundUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_HERO_BACKGROUND));
        if ($heroBackgroundUpload !== null) {
            $this->storyRepository->upsertTextField('hero', 'background_image_url', 'Hero background image URL', $heroBackgroundUpload);
        }

        $aboutMainImageUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_ABOUT_MAIN));
        if ($aboutMainImageUpload !== null) {
            $this->storyRepository->upsertTextField('about', 'main_image_url', 'About main image URL', $aboutMainImageUpload);
        }

        $aboutGalleryImageOneUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_1));
        if ($aboutGalleryImageOneUpload !== null) {
            $this->storyRepository->upsertTextField('about', 'gallery_image_1_url', 'About gallery image 1 URL', $aboutGalleryImageOneUpload);
        }

        $aboutGalleryImageTwoUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_2));
        if ($aboutGalleryImageTwoUpload !== null) {
            $this->storyRepository->upsertTextField('about', 'gallery_image_2_url', 'About gallery image 2 URL', $aboutGalleryImageTwoUpload);
        }

        $aboutGalleryImageThreeUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_3));
        if ($aboutGalleryImageThreeUpload !== null) {
            $this->storyRepository->upsertTextField('about', 'gallery_image_3_url', 'About gallery image 3 URL', $aboutGalleryImageThreeUpload);
        }

        $aboutGalleryImageFourUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_ABOUT_GALLERY_4));
        if ($aboutGalleryImageFourUpload !== null) {
            $this->storyRepository->upsertTextField('about', 'gallery_image_4_url', 'About gallery image 4 URL', $aboutGalleryImageFourUpload);
        }
    }

    // update detail content fields and hero/media images
    private function updateDetailContent(StoryUpdatePayload $payload): void
    {
        foreach ($payload->fields as $fieldUpdate) {
            $this->storyRepository->upsertTextField(
                (string)($fieldUpdate['sectionKey'] ?? ''),
                (string)($fieldUpdate['fieldKey'] ?? ''),
                (string)($fieldUpdate['fieldLabel'] ?? ''),
                trim((string)($fieldUpdate['value'] ?? ''))
            );
        }

        $detailImageUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_DETAIL_HERO));
        if ($detailImageUpload !== null) {
            $this->storyRepository->upsertTextField('detail_top', 'image_url', 'Detail hero image URL', $detailImageUpload);
        }

        $detailMediaLeftUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_DETAIL_MEDIA_LEFT));
        if ($detailMediaLeftUpload !== null) {
            $this->storyRepository->upsertTextField('detail_media', 'left_image_url', 'Detail media left image', $detailMediaLeftUpload);
        }

        $detailMediaRightUpload = $this->storeImageUpload($this->resolveUpload($payload, StoryUpdatePayload::UPLOAD_DETAIL_MEDIA_RIGHT));
        if ($detailMediaRightUpload !== null) {
            $this->storyRepository->upsertTextField('detail_media', 'right_image_url', 'Detail media right image', $detailMediaRightUpload);
        }
    }

    // update detail highlights (cards with images)
    private function updateDetailHighlights(StoryUpdatePayload $payload): void
    {
        $cards = [];

        foreach ($payload->highlights as $highlightUpdate) {
            $title = trim((string)($highlightUpdate['title'] ?? ''));
            $body = trim((string)($highlightUpdate['body'] ?? ''));
            $image = trim((string)($highlightUpdate['image'] ?? ''));

            $uploadedImagePath = $this->storeCardUpload($this->resolveUpload($payload, $highlightUpdate['uploadKey'] ?? null));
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

    // update detail gallery (images + captions)
    private function updateDetailGallery(StoryUpdatePayload $payload): void
    {
        $galleryItems = [];

        foreach ($payload->gallery as $galleryUpdate) {
            $image = trim((string)($galleryUpdate['image'] ?? ''));
            $caption = trim((string)($galleryUpdate['caption'] ?? ''));

            $uploadedImagePath = $this->storeCardUpload($this->resolveUpload($payload, $galleryUpdate['uploadKey'] ?? null));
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

    // get a specific upload from the payload by key
    private function resolveUpload(StoryUpdatePayload $payload, mixed $uploadKey): ?StoryUpload
    {
        if (!is_string($uploadKey) || $uploadKey === '') {
            return null;
        }

        return $payload->uploads[$uploadKey] ?? null;
    }

    // resolve the value for a field based on its type
    private function resolveFieldValue(object $field): mixed
    {
        return match ($field->field_type) {
            'number' => $field->number_value,
            'boolean' => $field->boolean_value,
            'media' => $field->media_id ? $this->storyRepository->findMediaPathById((int)$field->media_id) : null,
            default => $field->text_value,
        };
    }

    // store a card image upload and return its path
    private function storeCardUpload(?StoryUpload $upload): ?string
    {
        return $this->storeUpload(
            $upload,
            'Card image upload failed',
            'Card image too large (max 3MB)',
            'Invalid card image upload',
            'Only JPG/PNG/WEBP allowed for card images',
            'Failed to store card image'
        );
    }

    // store a general image upload and return its path
    private function storeImageUpload(?StoryUpload $upload): ?string
    {
        return $this->storeUpload(
            $upload,
            'Image upload failed',
            'Image too large (max 3MB)',
            'Invalid image upload',
            'Only JPG/PNG/WEBP allowed for images',
            'Failed to store image'
        );
    }

    // handle the actual file upload logic (validates, moves, returns path)
    private function storeUpload(
        ?StoryUpload $upload,
        string $uploadFailedMessage,
        string $tooLargeMessage,
        string $invalidUploadMessage,
        string $invalidMimeMessage,
        string $storeFailedMessage,
    ): ?string {
        if ($upload === null) {
            return null;
        }

        $uploadError = $upload->error;
        if ($uploadError === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($uploadError !== UPLOAD_ERR_OK) {
            throw new \Exception($uploadFailedMessage);
        }

        $sizeInBytes = $upload->size;
        if ($sizeInBytes > 3_000_000) {
            throw new \Exception($tooLargeMessage);
        }

        $temporaryPath = $upload->tmpName;
        if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
            throw new \Exception($invalidUploadMessage);
        }

        $mimeType = mime_content_type($temporaryPath) ?: '';
        $extensionByMimeType = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $fileExtension = $extensionByMimeType[$mimeType] ?? null;
        if ($fileExtension === null) {
            throw new \Exception($invalidMimeMessage);
        }

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0775, true);
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
        $targetPath = $uploadDirectory . '/' . $fileName;
        if (!move_uploaded_file($temporaryPath, $targetPath)) {
            throw new \Exception($storeFailedMessage);
        }

        return '/uploads/' . $fileName;
    }
}
