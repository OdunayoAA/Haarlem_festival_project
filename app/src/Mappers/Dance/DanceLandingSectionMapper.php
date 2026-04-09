<?php

namespace App\Mappers\Dance;

use App\Models\Admin\Dance\DanceLandingAboutInput;
use App\Models\Admin\Dance\DanceLandingArtistsInput;
use App\Models\Admin\Dance\DanceFestivalPassInput;
use App\Models\Admin\Dance\DanceLandingHeroInput;
use App\Models\Admin\Dance\DanceLandingPageInput;
use App\Models\Admin\Dance\DanceLandingPassesInput;
use App\Models\Admin\Dance\DanceLandingProgramInput;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Commerce\FestivalPass;

final class DanceLandingSectionMapper
{
    /**
     * @param FestivalPass[] $festivalPasses
     */
    public function toInput(array $sections, array $festivalPasses = []): DanceLandingPageInput
    {
        return new DanceLandingPageInput(
            $this->hero($sections['hero_banner']),
            $this->about($sections['about_section']),
            $this->artists($sections['artists_section']),
            $this->program($sections['program_section']),
            $this->passes($sections['festival_passes'], $festivalPasses),
        );
    }

    public function apply(array $sections, DanceLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['about_section'], $input->about, $store);
        $this->applyArtists($sections['artists_section'], $input->artists);
        $this->applyProgram($sections['program_section'], $input->program);
        $this->applyPasses($sections['festival_passes'], $input->passes);
    }

    private function hero(PageSection $section): DanceLandingHeroInput
    {
        return new DanceLandingHeroInput(
            trim((string) ($section->labelText ?? '')),
            trim((string) ($section->title ?? '')),
            trim((string) ($section->subtitle ?? '')),
            trim((string) ($section->buttonText ?? '')),
            trim((string) ($section->imageUrl ?? '')),
        );
    }

    private function about(PageSection $section): DanceLandingAboutInput
    {
        return new DanceLandingAboutInput(
            trim((string) ($section->buttonText ?? '')),
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
            trim((string) ($section->labelText ?? '')),
            trim((string) ($section->subtitle ?? '')),
            trim((string) ($section->imageUrl ?? '')),
        );
    }

    private function artists(PageSection $section): DanceLandingArtistsInput
    {
        return new DanceLandingArtistsInput(trim((string) ($section->title ?? '')));
    }

    private function program(PageSection $section): DanceLandingProgramInput
    {
        $payload = $this->payload($section->content);
        return new DanceLandingProgramInput(
            trim((string) ($section->title ?? '')),
            trim((string) ($payload['allFilterLabel'] ?? '')),
            trim((string) ($payload['fridayFilterLabel'] ?? '')),
            trim((string) ($payload['saturdayFilterLabel'] ?? '')),
            trim((string) ($payload['sundayFilterLabel'] ?? '')),
            trim((string) ($payload['viewArtistLabel'] ?? '')),
            trim((string) ($payload['addToCartLabel'] ?? '')),
            trim((string) ($payload['popupTitle'] ?? '')),
        );
    }

    /**
     * @param FestivalPass[] $festivalPasses
     */
    private function passes(PageSection $section, array $festivalPasses = []): DanceLandingPassesInput
    {
        return new DanceLandingPassesInput(
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
            trim((string) ($section->subtitle ?? '')),
            array_map(
                fn(FestivalPass $pass): DanceFestivalPassInput => new DanceFestivalPassInput(
                    $pass->id,
                    trim($pass->title),
                    trim((string) ($pass->subtitle ?? '')),
                    number_format($pass->price, 2, '.', ''),
                    trim((string) ($pass->badgeText ?? '')),
                    trim((string) ($pass->disclaimer ?? '')),
                    trim((string) ($pass->imageUrl ?? '')),
                    null,
                    trim((string) ($pass->buttonText ?? '')),
                    $pass->sortOrder,
                ),
                $festivalPasses
            ),
        );
    }

    private function applyHero(PageSection $section, DanceLandingHeroInput $input, callable $store): void
    {
        $section->label_text = $this->nullable($input->eyebrow);
        $section->title = $this->nullable($input->title);
        $section->subtitle = $this->nullable($input->subtitle);
        $section->button_text = $this->nullable($input->buttonLabel);
        $section->button_url = '#dance-events';
        $section->image_url = $store($input->backgroundImage, $input->backgroundImageUpload);
    }

    private function applyAbout(PageSection $section, DanceLandingAboutInput $input, callable $store): void
    {
        $section->button_text = $this->nullable($input->eyebrow);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->label_text = $this->nullable($input->imageCardLabel);
        $section->subtitle = $this->nullable($input->imageCardTitle);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyArtists(PageSection $section, DanceLandingArtistsInput $input): void
    {
        $section->title = $this->nullable($input->title);
    }

    private function applyProgram(PageSection $section, DanceLandingProgramInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->json([
            'allFilterLabel' => $input->allDaysLabel,
            'fridayFilterLabel' => $input->fridayLabel,
            'saturdayFilterLabel' => $input->saturdayLabel,
            'sundayFilterLabel' => $input->sundayLabel,
            'viewArtistLabel' => $input->viewArtistLabel,
            'addToCartLabel' => $input->addToCartLabel,
            'popupTitle' => $input->artistPopupTitle,
        ]);
    }

    private function applyPasses(PageSection $section, DanceLandingPassesInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->introText);
        $section->subtitle = $this->nullable($input->emptyText);
    }

    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
