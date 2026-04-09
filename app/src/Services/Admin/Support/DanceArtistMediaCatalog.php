<?php

namespace App\Services\Admin\Support;

use App\Models\Admin\Artist\AdminArtistMediaInput;

final class DanceArtistMediaCatalog
{
    /**
     * @return AdminArtistMediaInput[]
     */
    public function defaults(array $currentValues = []): array
    {
        return array_map(
            static fn(array $slot): AdminArtistMediaInput => new AdminArtistMediaInput(
                imageType: $slot['type'],
                label: $slot['label'],
                helpText: $slot['help'],
                currentValue: trim((string) ($currentValues[$slot['type']] ?? '')),
            ),
            $this->definitions(),
        );
    }

    /**
     * @return array<int, array{type:string,label:string,help:string}>
     */
    private function definitions(): array
    {
        return [
            ['type' => 'hero', 'label' => 'Artist Hero Image', 'help' => 'Used by the main dance artist hero image.'],
            ['type' => 'top_song_1', 'label' => 'Top Song Cover 1', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_song_2', 'label' => 'Top Song Cover 2', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_song_3', 'label' => 'Top Song Cover 3', 'help' => 'Used in the left hero collage.'],
            ['type' => 'top_album_1', 'label' => 'Top Album Cover 1', 'help' => 'Used in the right hero collage.'],
            ['type' => 'top_album_2', 'label' => 'Top Album Cover 2', 'help' => 'Used in the right hero collage.'],
            ['type' => 'top_album_3', 'label' => 'Top Album Cover 3', 'help' => 'Used in the right hero collage.'],
            ['type' => 'career_bg', 'label' => 'Career Background Image', 'help' => 'Used behind the artist career stats.'],
            ['type' => 'career_image', 'label' => 'Career Portrait Image', 'help' => 'Used inside the career highlight section.'],
            ['type' => 'gallery_1', 'label' => 'Gallery Image 1', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_2', 'label' => 'Gallery Image 2', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_3', 'label' => 'Gallery Image 3', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_4', 'label' => 'Gallery Image 4', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_5', 'label' => 'Gallery Image 5', 'help' => 'Used in the dance artist gallery.'],
            ['type' => 'gallery_6', 'label' => 'Gallery Image 6', 'help' => 'Used in the dance artist gallery.'],
        ];
    }
}
