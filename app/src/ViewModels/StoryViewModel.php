<?php

namespace App\ViewModels;

use App\Framework\Csrf;

final class StoryViewModel
{
    public string $title = 'Story - Haarlem Festival';
    public string $css = '/css/story/homePage.css';

    /** @var array{page:mixed,sections:array<string,mixed>} */
    public array $storyContent;

    /** @var array<string,mixed> */
    public array $sections;

    public string $csrf = '';

    /** @param array{page:mixed,sections:array<string,mixed>} $storyContent */
    public function __construct(array $storyContent)
    {
        $this->storyContent = $storyContent;
        $this->sections = $storyContent['sections'] ?? [];
    }

    /** @param array{page:mixed,sections:array<string,mixed>} $storyContent */
    public static function forHomePage(array $storyContent): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story - Haarlem Festival';
        $vm->css = '/css/story/homePage.css';
        return $vm;
    }

    /** @param array{page:mixed,sections:array<string,mixed>} $storyContent */
    public static function forDetailPage(array $storyContent): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story Detail - Haarlem Festival';
        $vm->css = '/css/story/detailPage.css';
        return $vm;
    }

    /** @param array{page:mixed,sections:array<string,mixed>} $storyContent */
    public static function forAdminEdit(array $storyContent, string $csrf = ''): self
    {
        $vm = new self($storyContent);
        $vm->title = 'Story CMS';
        $vm->css = '/css/story/story_edit.css';
        $vm->csrf = $csrf ?: Csrf::token();
        return $vm;
    }

    public function field(string $sectionKey, string $fieldKey, mixed $defaultValue = ''): mixed
    {
        return $this->sections[$sectionKey]['fields'][$fieldKey] ?? $defaultValue;
    }

    public function text(string $sectionKey, string $fieldKey, string $defaultValue = ''): string
    {
        $value = $this->field($sectionKey, $fieldKey, $defaultValue);
        if ($value === null) {
            return $defaultValue;
        }

        $textValue = trim((string)$value);
        return $textValue === '' ? $defaultValue : $textValue;
    }

    /** @return array<int,string> */
    public function highlightsFilters(): array
    {
        $defaultFilters = ['All', 'Dutch', 'English', 'Thursday', 'Friday', 'Saturday', 'Sunday', 'Age 2+'];
        $csvValue = $this->text('highlights', 'filters_csv', '');
        if ($csvValue === '') {
            return $defaultFilters;
        }

        $filters = array_values(array_filter(array_map('trim', explode(',', $csvValue)), fn(string $value): bool => $value !== ''));
        return $filters === [] ? $defaultFilters : $filters;
    }

    /** @return array<int,array{title:string,meta:string,price:string,time:string,location:string,image:string,href:string}> */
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
                        'href' => trim((string)($decodedCard['href'] ?? '/events/stories/detail')),
                    ];
                }

                if ($cards !== []) {
                    return $cards;
                }
            }
        }

        return [
            ['title' => 'Winnie de Pooh', 'meta' => 'Age 4+ • Dutch', 'price' => '€9', 'time' => 'Thursday • 18:00 - 17:00', 'location' => 'Verhalenhuis Haarlem', 'image' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80', 'href' => '/events/stories/detail'],
            ['title' => 'Omdenken Podcast', 'meta' => 'Age 16+ • Dutch', 'price' => '€10', 'time' => 'Thursday • 19:00 - 20:15', 'location' => 'De Schuur', 'image' => 'https://images.unsplash.com/photo-1478737270239-2f02b77fc618?auto=format&fit=crop&w=900&q=80', 'href' => '/events/stories/detail'],
            ['title' => 'The Story of Buurderij Haarlem', 'meta' => 'Age 12+ • English', 'price' => 'Pay as you like', 'time' => 'Thursday • 20:30 - 21:45', 'location' => 'Koepelcafe', 'image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80', 'href' => '/events/stories/detail'],
            ['title' => 'Crime for children', 'meta' => 'Age 10+ • Dutch', 'price' => '€8', 'time' => 'Friday • 14:00 - 17:00', 'location' => 'Boom Huis', 'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=900&q=80', 'href' => '/events/stories/detail'],
        ];
    }

    /** @return array<int,array{title:string,body:string,image:string}> */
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

        return [
            [
                'title' => 'Pooh and the Honey Tree',
                'body' => "Pooh's honey craving becomes a sticky beehive adventure, but his clever plan goes hilariously off-track.",
                'image' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => 'Winnie The Ice Man',
                'body' => 'Just like the Icelandic bears, Winnie the Bear brings his icy self into the performance with jokes and winter weather.',
                'image' => 'https://images.unsplash.com/photo-1515169067865-5387ec356754?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'title' => "Eeyore's Lost Tail",
                'body' => "When Eeyore's tail disappears, the Hundred Acre Wood team up to find it.",
                'image' => 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=900&q=80',
            ],
        ];
    }

    /** @return array<int,array{image:string,caption:string}> */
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

        return [
            ['image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1000&q=80', 'caption' => 'Pooh on a bridge'],
            ['image' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=1000&q=80', 'caption' => 'Pooh performing on stage'],
            ['image' => 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?auto=format&fit=crop&w=1400&q=80', 'caption' => 'Pooh & friends after show'],
        ];
    }
}
