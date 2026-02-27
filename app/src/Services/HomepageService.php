<?php

namespace App\Services;

use App\Models\Homepage;
use App\Repository\HomepageRepository;
use App\Repository\IHomepageRepository;

final class HomepageService implements IHomepageService
{
    // Create the default HomepageService instance with the concrete HomepageRepository dependency.
    public static function createDefault(): self
    {
        return new self(new HomepageRepository());
    }

    // Initialize the service with the homepage repository used for read and write operations.
    public function __construct(private IHomepageRepository $homepageRepository) {}

    // Get the current homepage content model from storage for rendering and editing.
    public function get(): Homepage
    {
        // Ensure repository returns App\Models\Homepage
        return $this->homepageRepository->get();
    }

    // Update homepage content from submitted form data, validate business rules, persist changes, and process image uploads.
    public function update(array $postData, array $fileData): void
    {
        $existingHomepage = $this->homepageRepository->get();
        $homepage = $this->fromPost($postData, $existingHomepage);

        // business validation example
        if ($homepage->stats_days < 1) throw new \Exception('Stats days must be at least 1');
        if ($homepage->stats_event_count < 1) throw new \Exception('Stats event count must be at least 1');

        $this->homepageRepository->update($homepage);
        $this->saveImages($fileData);
    }

    // Build a complete Homepage DTO from posted form fields while preserving existing image paths when no new upload is provided.
    private function fromPost(array $postData, ?Homepage $existingHomepage = null): Homepage
    {
        $currentHomepage = $existingHomepage ?? new Homepage();

        // Build and return App\Models\Homepage instance
        return new Homepage(
            1,

            $currentHomepage->hero_image_path,
            $this->getStringFieldOrDefault($postData, 'hero_kicker', 'THE'),
            $this->getStringFieldOrDefault($postData, 'hero_title', 'HAARLEM'),
            $this->getStringFieldOrDefault($postData, 'hero_subtitle', 'FESTIVAL'),

            $this->getPositiveIntFieldOrDefault($postData, 'stats_days', 4),
            $this->getPositiveIntFieldOrDefault($postData, 'stats_event_count', 5),
            $this->getStringFieldOrDefault($postData, 'stats_venue_count_label', '20+'),
            $currentHomepage->stats_image_left_path,
            $currentHomepage->stats_image_right_path,

            $this->getStringFieldOrDefault($postData, 'about_kicker', 'About'),
            $this->getStringFieldOrDefault($postData, 'about_title', 'Experience THE FESTIVAL'),
            $this->getSanitizedHtmlField($postData, 'about_body_html'),

            $this->getStringFieldOrDefault($postData, 'explore_kicker', 'Explore'),
            $this->getStringFieldOrDefault($postData, 'explore_title', ''),
            $this->getSanitizedHtmlField($postData, 'explore_body_html'),
            $this->getStringFieldOrDefault($postData, 'explore_btn_label', 'Explore the locations'),
            $this->getInternalUrl($postData, 'explore_btn_href', '#'),

            $this->getDisplayMode($postData, 'explore_tile_a_mode', 'image'),
            $this->getOptionalStringField($postData, 'explore_tile_a_text'),
            $currentHomepage->explore_tile_a_image_path,

            $this->getDisplayMode($postData, 'explore_tile_b_mode', 'text'),
            $this->getOptionalStringField($postData, 'explore_tile_b_text'),
            $currentHomepage->explore_tile_b_image_path,

            $this->getDisplayMode($postData, 'explore_tile_c_mode', 'text'),
            $this->getOptionalStringField($postData, 'explore_tile_c_text'),
            $currentHomepage->explore_tile_c_image_path,

            $this->getDisplayMode($postData, 'explore_tile_d_mode', 'image'),
            $this->getOptionalStringField($postData, 'explore_tile_d_text'),
            $currentHomepage->explore_tile_d_image_path,

            $currentHomepage->history_image_path,
            $this->getStringFieldOrDefault($postData, 'history_kicker', 'Explore'),
            $this->getStringFieldOrDefault($postData, 'history_title', ''),
            $this->getSanitizedHtmlField($postData, 'history_body_html'),
            $this->getStringFieldOrDefault($postData, 'history_btn_label', 'Explore History'),
            $this->getInternalUrl($postData, 'history_btn_href', '#'),

            $currentHomepage->stories_image_path,
            $this->getStringFieldOrDefault($postData, 'stories_kicker', 'Explore'),
            $this->getStringFieldOrDefault($postData, 'stories_title', ''),
            $this->getSanitizedHtmlField($postData, 'stories_body_html'),
            $this->getStringFieldOrDefault($postData, 'stories_btn_label', 'Discover Stories'),
            $this->getInternalUrl($postData, 'stories_btn_href', '#'),

            $this->getStringFieldOrDefault($postData, 'promo_jazz_tag', 'Explore'),
            $this->getStringFieldOrDefault($postData, 'promo_jazz_title', ''),
            $this->getStringFieldOrDefault($postData, 'promo_jazz_body', ''),
            $currentHomepage->promo_jazz_image_path,
            $this->getStringFieldOrDefault($postData, 'promo_jazz_btn_label', 'Explore More'),
            $this->getInternalUrl($postData, 'promo_jazz_btn_href', '#'),

            $this->getStringFieldOrDefault($postData, 'promo_late_tag', 'Explore'),
            $this->getStringFieldOrDefault($postData, 'promo_late_title', ''),
            $this->getStringFieldOrDefault($postData, 'promo_late_body', ''),
            $currentHomepage->promo_late_image_path,
            $this->getStringFieldOrDefault($postData, 'promo_late_btn_label', 'Explore More'),
            $this->getInternalUrl($postData, 'promo_late_btn_href', '#'),

            $this->getStringFieldOrDefault($postData, 'food_bg_word', 'FOOD FOOD FOOD FOOD FOOD FOOD'),
            $this->getStringFieldOrDefault($postData, 'food_title', 'YUMMY Experience'),
            $this->getStringFieldOrDefault($postData, 'food_subtitle', 'Where Haarlem comes to taste.'),
            $this->getSanitizedHtmlField($postData, 'food_body_html'),
            $this->getStringFieldOrDefault($postData, 'food_btn_label', 'Explore Restaurants'),
            $this->getInternalUrl($postData, 'food_btn_href', '#'),
            $currentHomepage->food_image_left_path,
            $currentHomepage->food_image_right_path,

            $this->getStringFieldOrDefault($postData, 'locations_title', 'Check locations'),
            $this->getStringFieldOrDefault($postData, 'locations_subtitle', 'Filter by Event Type'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_title', 'Filter by Event Type'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_help', "Select the types of events you're interested in"),
            $this->getStringFieldOrDefault($postData, 'locations_filter_show_all_label', 'Show all events'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_food_label', '🍽 Food'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_music_label', '🎵 Music'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_jazz_label', '🎷 Jazz'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_story_label', '📖 Story Telling'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_history_label', '🏛 History'),
            $this->getStringFieldOrDefault($postData, 'locations_filter_dance_label', '💃 Dance'),
            $this->getSanitizedHtmlField($postData, 'locations_body_html'),
            $currentHomepage->locations_map_image_path
        );
    }

    // Iterate through all configured upload fields and attempt to store each image for the matching homepage field.
    private function saveImages(array $fileData): void
    {
        foreach ($this->uploadMap() as $uploadField => $fieldKey) {
            $this->tryUpload($fileData, $uploadField, $fieldKey);
        }
    }

    // Return the mapping between upload input names and repository field keys so uploads can be processed consistently.
    private function uploadMap(): array
    {
        return [
            'hero_image_path' => 'hero_image_path',

            'stats_image_left_path' => 'stats_image_left_path',
            'stats_image_right_path' => 'stats_image_right_path',

            'explore_tile_a_image_path' => 'explore_tile_a_image_path',
            'explore_tile_b_image_path' => 'explore_tile_b_image_path',
            'explore_tile_c_image_path' => 'explore_tile_c_image_path',
            'explore_tile_d_image_path' => 'explore_tile_d_image_path',

            'history_image_path' => 'history_image_path',
            'stories_image_path' => 'stories_image_path',

            'promo_jazz_image_path' => 'promo_jazz_image_path',
            'promo_late_image_path' => 'promo_late_image_path',

            'food_image_left_path' => 'food_image_left_path',
            'food_image_right_path' => 'food_image_right_path',

            'locations_map_image_path' => 'locations_map_image_path',
        ];
    }

    // Handle one upload field by storing the file when present and saving the resulting path to the homepage repository.
    private function tryUpload(array $fileData, string $uploadField, string $fieldKey): void
    {
        $uploadedFile = $fileData[$uploadField] ?? null;
        $storedImagePath = $uploadedFile ? $this->storeImage($uploadedFile) : null;
        if ($storedImagePath) $this->homepageRepository->saveImage($fieldKey, $storedImagePath);
    }

    // Validate an uploaded image, store it in the uploads directory, and return the public path used by the frontend.
    private function storeImage(array $file): ?string
    {
        $uploadError = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($uploadError === UPLOAD_ERR_NO_FILE) return null;
        if ($uploadError === UPLOAD_ERR_INI_SIZE || $uploadError === UPLOAD_ERR_FORM_SIZE) {
            throw new \Exception('Image too large for current upload settings.');
        }
        if ($uploadError !== UPLOAD_ERR_OK) throw new \Exception('Upload failed. Please try again.');

        $maxAllowedBytes = $this->maxUploadBytes();
        if ((int)($file['size'] ?? 0) > $maxAllowedBytes) {
            $maxInMegabytes = (int)floor($maxAllowedBytes / (1024 * 1024));
            throw new \Exception("Image too large (max {$maxInMegabytes}MB)");
        }

        $temporaryFilePath = (string)($file['tmp_name'] ?? '');
        if ($temporaryFilePath === '' || !is_uploaded_file($temporaryFilePath)) throw new \Exception('Invalid upload');

        $mimeType = mime_content_type($temporaryFilePath) ?: '';
        $fileExtension = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mimeType] ?? null;
        if (!$fileExtension) throw new \Exception('Only JPG/PNG/WEBP allowed');

        $uploadDirectory = __DIR__ . '/../../public/uploads';
        if (!is_dir($uploadDirectory)) mkdir($uploadDirectory, 0775, true);

        $fileName = bin2hex(random_bytes(16)) . '.' . $fileExtension;
        if (!move_uploaded_file($temporaryFilePath, $uploadDirectory . '/' . $fileName)) throw new \Exception('Upload failed');

        return '/uploads/' . $fileName;
    }

    // Read an HTML field from post data and sanitize it before storing to prevent unsafe markup.
    private function getSanitizedHtmlField(array $postData, string $fieldName): string
    {
        return $this->cleanHtml((string)($postData[$fieldName] ?? ''));
    }

    // Remove dangerous HTML content and keep only basic formatting tags that are allowed in CMS text areas.
    private function cleanHtml(string $html): string
    {
        $html = preg_replace('~<\s*script[^>]*>.*?<\s*/\s*script\s*>~is', '', $html) ?? '';
        // allow basic formatting only
        return strip_tags($html, '<p><br><b><strong><i><em><ul><ol><li><a>');
    }

    // Normalize display mode values and enforce only supported options for tile presentation.
    private function getDisplayMode(array $postData, string $fieldName, string $defaultValue): string
    {
        $modeValue = strtolower(trim((string)($postData[$fieldName] ?? $defaultValue)));
        return in_array($modeValue, ['image', 'text'], true) ? $modeValue : $defaultValue;
    }

    // Normalize and validate internal URL values so only safe in-app links or hash links are accepted.
    private function getInternalUrl(array $postData, string $fieldName, string $defaultValue): string
    {
        $urlValue = trim((string)($postData[$fieldName] ?? $defaultValue));
        if ($urlValue === '') return $defaultValue;
        // allow internal only (/something) or '#'
        if ($urlValue === '#' || str_starts_with($urlValue, '/')) return $urlValue;
        return $defaultValue;
    }

    // Get a trimmed string field and fall back to the provided default when the field is missing or empty.
    private function getStringFieldOrDefault(array $postData, string $fieldName, string $defaultValue): string
    {
        $value = trim((string)($postData[$fieldName] ?? $defaultValue));
        return $value === '' ? $defaultValue : $value;
    }

    // Get a trimmed optional string field and return null when no meaningful value was provided.
    private function getOptionalStringField(array $postData, string $fieldName): ?string
    {
        $value = trim((string)($postData[$fieldName] ?? ''));
        return $value === '' ? null : $value;
    }

    // Parse a numeric field and ensure it stays positive, otherwise use the given fallback default value.
    private function getPositiveIntFieldOrDefault(array $postData, string $fieldName, int $defaultValue): int
    {
        $value = (int)($postData[$fieldName] ?? $defaultValue);
        return $value > 0 ? $value : $defaultValue;
    }

    // Compute the effective max upload size based on PHP upload and post limits to enforce file size validation.
    private function maxUploadBytes(): int
    {
        $uploadMaxBytes = $this->iniSizeToBytes((string)ini_get('upload_max_filesize'));
        $postMaxBytes = $this->iniSizeToBytes((string)ini_get('post_max_size'));

        if ($uploadMaxBytes <= 0 && $postMaxBytes <= 0) return 512 * 1024 * 1024;
        if ($uploadMaxBytes <= 0) return $postMaxBytes;
        if ($postMaxBytes <= 0) return $uploadMaxBytes;

        return min($uploadMaxBytes, $postMaxBytes);
    }

    // Convert shorthand php.ini size values like 2M or 1G into bytes for numeric comparisons.
    private function iniSizeToBytes(string $sizeValue): int
    {
        $normalizedValue = trim($sizeValue);
        if ($normalizedValue === '') return 0;

        $lastCharacter = strtolower(substr($normalizedValue, -1));
        $numericValue = (float)$normalizedValue;

        return match ($lastCharacter) {
            'g' => (int)($numericValue * 1024 * 1024 * 1024),
            'm' => (int)($numericValue * 1024 * 1024),
            'k' => (int)($numericValue * 1024),
            default => (int)$numericValue,
        };
    }
}
