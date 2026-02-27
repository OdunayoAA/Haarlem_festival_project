<?php

namespace App\ViewModels;

use App\Framework\Csrf;
use App\Models\Story;

final class StoryViewModel
{
    // The page title for the story view (used for browser tab and header)
    public string $title = 'Story - Haarlem Festival';

    // The CSS file path for the story view (controls styling for homepage/detail/admin)
    public string $css = '/css/story/homePage.css';

    // The main Story model instance containing all story data from the database
    public Story $storyContent;

    /**
     * Sections and their fields for the story page, structured as:
     * [sectionKey => ['section' => CmsSection, 'fields' => [...]]]
     * Used to render dynamic content blocks from CMS.
     */
    public array $sections;

    // CSRF token for admin edit forms (empty unless set for admin context)
    public string $csrf = '';

    // Sets up the view model with story content and CMS sections
    public function __construct(Story $storyContent)
    {
        $this->storyContent = $storyContent;
        $this->sections = $storyContent->sections;
    }

    // Factory for homepage view: sets homepage title and CSS
    public static function forHomePage(Story $storyContent): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story - Haarlem Festival';
        $vm->css = '/css/story/homePage.css';
        return $vm;
    }

    // Factory for detail page view: sets detail page title and CSS
    public static function forDetailPage(Story $storyContent): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story Detail - Haarlem Festival';
        $vm->css = '/css/story/detailPage.css';
        return $vm;
    }

    // Factory for admin edit view: sets admin title, CSS, and CSRF token
    public static function forAdminEdit(Story $storyContent, string $csrf = ''): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story CMS';
        $vm->css = '/css/story/story_edit.css';
        $vm->csrf = $csrf ?: Csrf::token();
        return $vm;
    }

    // Gets a field value from a CMS section, with optional default
    public function field(string $sectionKey, string $fieldKey, mixed $defaultValue = ''): mixed
    {
        return $this->storyContent->field($sectionKey, $fieldKey, $defaultValue);
    }

    // Gets a text field from a CMS section, always returns string
    public function text(string $sectionKey, string $fieldKey, string $defaultValue = ''): string
    {
        // Always pass a string as default to avoid type error in Story::text()
        return $this->storyContent->text($sectionKey, $fieldKey, $defaultValue ?? '');
    }

    /**
     * Returns filters for highlights section as an array of strings.
     * Parses CSV from CMS field.
     */
    public function highlightsFilters(): array
    {
        $csvValue = $this->text('highlights', 'filters_csv', '');
        if ($csvValue === '') {
            return [];
        }
        $filters = array_values(array_filter(array_map('trim', explode(',', $csvValue)), fn(string $value): bool => $value !== ''));
        return $filters;
    }

    /**
     * Returns story cards for highlights section.
     * Decodes JSON from CMS field into array of card data.
     */
    public function storyCards(): array
    {
        $jsonValue = $this->text('highlights', 'cards_json', '');
        if ($jsonValue !== '') {
            $decodedCards = json_decode($jsonValue, true);
            if (is_array($decodedCards) && $decodedCards !== []) {
                $cards = [];
                foreach ($decodedCards as $decodedCard) {
                    if (!is_array($decodedCard)) {
                        continue;
                    }
                    $cards[] = [
                        'title' => trim((string)($decodedCard['title'] ?? '')),
                        'meta' => trim((string)($decodedCard['meta'] ?? '')),
                        'price' => trim((string)($decodedCard['price'] ?? '')),
                        'time' => trim((string)($decodedCard['time'] ?? '')),
                        'location' => trim((string)($decodedCard['location'] ?? '')),
                        'image' => trim((string)($decodedCard['image'] ?? '')),
                        'href' => trim((string)($decodedCard['href'] ?? '')),
                    ];
                }
                if ($cards !== []) {
                    return $cards;
                }
            }
        }
        return [];
    }

    /**
     * Returns detail highlight cards for detail_highlights section.
     * Decodes JSON from CMS field into array of card data.
     */
    public function detailHighlightCards(): array
    {
        $jsonValue = $this->text('detail_highlights', 'cards_json', '');
        if ($jsonValue !== '') {
            $decodedCards = json_decode($jsonValue, true);
            if (is_array($decodedCards) && $decodedCards !== []) {
                $cards = [];
                foreach ($decodedCards as $decodedCard) {
                    if (!is_array($decodedCard)) {
                        continue;
                    }
                    $cards[] = [
                        'title' => trim((string)($decodedCard['title'] ?? '')),
                        'body' => trim((string)($decodedCard['body'] ?? '')),
                        'image' => trim((string)($decodedCard['image'] ?? '')),
                    ];
                }
                if ($cards !== []) {
                    return $cards;
                }
            }
        }
        return [];
    }

    /**
     * Returns gallery images for detail_gallery section.
     * Decodes JSON from CMS field into array of image/caption pairs.
     */
    public function detailGalleryImages(): array
    {
        $jsonValue = $this->text('detail_gallery', 'images_json', '');
        if ($jsonValue !== '') {
            $decodedImages = json_decode($jsonValue, true);
            if (is_array($decodedImages) && $decodedImages !== []) {
                $images = [];
                foreach ($decodedImages as $decodedImage) {
                    if (!is_array($decodedImage)) {
                        continue;
                    }
                    $imagePath = trim((string)($decodedImage['image'] ?? ''));
                    if ($imagePath === '') {
                        continue;
                    }
                    $images[] = [
                        'image' => $imagePath,
                        'caption' => trim((string)($decodedImage['caption'] ?? '')),
                    ];
                }
                if ($images !== []) {
                    return $images;
                }
            }
        }
        return [];
    }
}
