<?php

namespace App\Mappers\Dance;

use App\Models\Admin\Dance\DanceArtistCareerInput;
use App\Models\Admin\Dance\DanceArtistGalleryInput;
use App\Models\Admin\Dance\DanceArtistHeroInput;
use App\Models\Admin\Dance\DanceArtistPageInput;
use App\Models\Admin\Dance\DanceArtistPlatformsInput;
use App\Models\Admin\Dance\DanceArtistScheduleInput;
use App\Models\Admin\Dance\DanceArtistTracksInput;
use App\Models\Database\Content\PageSection;

final class DanceArtistPageSectionMapper
{
    public function toInput(array $sections): DanceArtistPageInput
    {
        return new DanceArtistPageInput(
            $this->hero($sections['artist_hero']),
            $this->tracks($sections['artist_tracks']),
            $this->career($sections['artist_career']),
            $this->schedule($sections['artist_schedule']),
            $this->gallery($sections['artist_gallery']),
            $this->platforms($sections['artist_platforms']),
        );
    }

    public function apply(array $sections, DanceArtistPageInput $input): void
    {
        $this->applyHero($sections['artist_hero'], $input->hero);
        $this->applyTracks($sections['artist_tracks'], $input->tracks);
        $this->applyCareer($sections['artist_career'], $input->career);
        $this->applySchedule($sections['artist_schedule'], $input->schedule);
        $this->applyGallery($sections['artist_gallery'], $input->gallery);
        $this->applyPlatforms($sections['artist_platforms'], $input->platforms);
    }

    private function hero(PageSection $section): DanceArtistHeroInput
    {
        return new DanceArtistHeroInput(
            trim((string) ($section->subtitle ?? '')),
            trim((string) ($section->labelText ?? '')),
            trim((string) ($section->buttonText ?? '')),
            trim((string) ($section->content ?? '')),
        );
    }

    private function tracks(PageSection $section): DanceArtistTracksInput
    {
        return new DanceArtistTracksInput(trim((string) ($section->title ?? '')));
    }

    private function career(PageSection $section): DanceArtistCareerInput
    {
        return new DanceArtistCareerInput(
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
        );
    }

    private function schedule(PageSection $section): DanceArtistScheduleInput
    {
        return new DanceArtistScheduleInput(trim((string) ($section->title ?? '')));
    }

    private function gallery(PageSection $section): DanceArtistGalleryInput
    {
        return new DanceArtistGalleryInput(trim((string) ($section->title ?? '')));
    }

    private function platforms(PageSection $section): DanceArtistPlatformsInput
    {
        return new DanceArtistPlatformsInput(trim((string) ($section->content ?? '')));
    }

    private function applyHero(PageSection $section, DanceArtistHeroInput $input): void
    {
        $section->subtitle = $this->nullable($input->topSongsHeading);
        $section->label_text = $this->nullable($input->topAlbumsHeading);
        $section->button_text = $this->nullable($input->scheduleButtonLabel);
        $section->button_url = '#event-schedule';
        $section->content = $this->nullable($input->introText);
    }

    private function applyTracks(PageSection $section, DanceArtistTracksInput $input): void
    {
        $section->title = $this->nullable($input->title);
    }

    private function applyCareer(PageSection $section, DanceArtistCareerInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
    }

    private function applySchedule(PageSection $section, DanceArtistScheduleInput $input): void
    {
        $section->title = $this->nullable($input->title);
    }

    private function applyGallery(PageSection $section, DanceArtistGalleryInput $input): void
    {
        $section->title = $this->nullable($input->title);
    }

    private function applyPlatforms(PageSection $section, DanceArtistPlatformsInput $input): void
    {
        $section->content = $this->nullable($input->platformList);
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
