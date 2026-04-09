<?php

namespace App\Mappers\Dance;

use App\Models\Admin\Dance\DanceArtistCareerInput;
use App\Models\Admin\Dance\DanceArtistGalleryInput;
use App\Models\Admin\Dance\DanceArtistHeroInput;
use App\Models\Admin\Dance\DanceArtistPageInput;
use App\Models\Admin\Dance\DanceArtistPlatformsInput;
use App\Models\Admin\Dance\DanceArtistScheduleInput;
use App\Models\Admin\Dance\DanceArtistTracksInput;

final class DanceArtistPageRequestMapper
{
    public function fromRequest(array $post, DanceArtistPageInput $stored): DanceArtistPageInput
    {
        return new DanceArtistPageInput(
            $this->hero($post, $stored),
            $this->tracks($post, $stored),
            $this->career($post, $stored),
            $this->schedule($post, $stored),
            $this->gallery($post, $stored),
            $this->platforms($post, $stored),
        );
    }

    private function hero(array $post, DanceArtistPageInput $stored): DanceArtistHeroInput
    {
        return new DanceArtistHeroInput(
            $this->text($post, 'hero_top_songs_heading', $stored->hero->topSongsHeading),
            $this->text($post, 'hero_top_albums_heading', $stored->hero->topAlbumsHeading),
            $this->text($post, 'hero_schedule_button_label', $stored->hero->scheduleButtonLabel),
            $this->text($post, 'hero_intro_text', $stored->hero->introText),
        );
    }

    private function tracks(array $post, DanceArtistPageInput $stored): DanceArtistTracksInput
    {
        return new DanceArtistTracksInput($this->text($post, 'tracks_title', $stored->tracks->title));
    }

    private function career(array $post, DanceArtistPageInput $stored): DanceArtistCareerInput
    {
        return new DanceArtistCareerInput(
            $this->text($post, 'career_title', $stored->career->title),
            $this->text($post, 'career_body', $stored->career->body),
        );
    }

    private function schedule(array $post, DanceArtistPageInput $stored): DanceArtistScheduleInput
    {
        return new DanceArtistScheduleInput($this->text($post, 'schedule_title', $stored->schedule->title));
    }

    private function gallery(array $post, DanceArtistPageInput $stored): DanceArtistGalleryInput
    {
        return new DanceArtistGalleryInput($this->text($post, 'gallery_title', $stored->gallery->title));
    }

    private function platforms(array $post, DanceArtistPageInput $stored): DanceArtistPlatformsInput
    {
        return new DanceArtistPlatformsInput($this->text($post, 'platforms_list', $stored->platforms->platformList));
    }

    private function text(array $post, string $key, string $fallback = ''): string
    {
        $value = $post[$key] ?? $fallback;
        return is_string($value) ? trim($value) : $fallback;
    }
}
