<?php

namespace App\Services\Admin\Support;

use App\Enum\EventType;
use App\Models\Admin\Event\AdminEventMediaInput;

final class EventMediaCatalog
{
    /**
     * @return AdminEventMediaInput[]
     */
    public function defaults(EventType $eventType, array $currentValues = []): array
    {
        return array_map(
            static fn(array $slot): AdminEventMediaInput => new AdminEventMediaInput(
                imageType: $slot['type'],
                label: $slot['label'],
                helpText: $slot['help'],
                currentValue: trim((string) ($currentValues[$slot['type']] ?? '')),
            ),
            $this->definitions($eventType),
        );
    }

    /**
     * @return array<int, array{type:string,label:string,help:string}>
     */
    private function definitions(EventType $eventType): array
    {
        return match ($eventType) {
            EventType::Jazz => [
                ['type' => 'detail_hero', 'label' => 'Detail Hero Image', 'help' => 'Used by the Jazz detail hero banner.'],
                ['type' => 'gallery_1', 'label' => 'Gallery Image 1', 'help' => 'Used in the Jazz photo gallery.'],
                ['type' => 'gallery_2', 'label' => 'Gallery Image 2', 'help' => 'Used in the Jazz photo gallery.'],
                ['type' => 'gallery_3', 'label' => 'Gallery Image 3', 'help' => 'Used in the Jazz photo gallery.'],
            ],
            EventType::Yummy => [
                ['type' => 'hero_section_bg', 'label' => 'Hero Image', 'help' => 'Used by the Yummy detail hero image.'],
                ['type' => 'sessions_timing_image', 'label' => 'Sessions Image', 'help' => 'Used beside the sessions and timing block.'],
                ['type' => 'pricing_section_img_1', 'label' => 'Pricing Image 1', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'pricing_section_img_2', 'label' => 'Pricing Image 2', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'pricing_section_img_3', 'label' => 'Pricing Image 3', 'help' => 'Used in the Yummy pricing collage.'],
                ['type' => 'restaurant_entrance', 'label' => 'Gallery Image 1', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'interior_seating_area', 'label' => 'Gallery Image 2', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'dish', 'label' => 'Gallery Image 3', 'help' => 'Used in the Yummy gallery section.'],
                ['type' => 'decoration', 'label' => 'Gallery Image 4', 'help' => 'Used in the Yummy gallery section.'],
            ],
            default => [],
        };
    }
}
