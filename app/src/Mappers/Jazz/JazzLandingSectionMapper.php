<?php

namespace App\Mappers\Jazz;

use App\Models\Admin\Jazz\JazzLandingAboutInput;
use App\Models\Admin\Jazz\JazzLandingArtistOverviewInput;
use App\Models\Admin\Jazz\JazzFestivalPassInput;
use App\Models\Admin\Jazz\JazzLandingHeroInput;
use App\Models\Admin\Jazz\JazzLandingPageInput;
use App\Models\Admin\Jazz\JazzLandingPassesInput;
use App\Models\Database\Content\PageSection;
use App\Models\Database\Commerce\FestivalPass;

final class JazzLandingSectionMapper
{
    /**
     * @param array<string, PageSection> $sections
     * @param FestivalPass[] $festivalPasses
     */
    public function toInput(array $sections, array $festivalPasses = []): JazzLandingPageInput
    {
        return new JazzLandingPageInput(
            $this->hero($sections['hero_banner']),
            $this->about($sections['about_section']),
            $this->artistOverview($sections['artist_overview']),
            $this->passes($sections['festival_passes'], $festivalPasses),
        );
    }

    /**
     * @param array<string, PageSection> $sections
     */
    public function apply(array $sections, JazzLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['about_section'], $input->about, $store);
        $this->applyArtistOverview($sections['artist_overview'], $input->artistOverview);
        $this->applyPasses($sections['festival_passes'], $input->passes);
    }

    private function hero(PageSection $section): JazzLandingHeroInput
    {
        return new JazzLandingHeroInput(
            trim((string) ($section->subtitle ?? '')),
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
            trim((string) ($section->buttonText ?? '')),
            trim((string) ($section->imageUrl ?? '')),
        );
    }

    private function about(PageSection $section): JazzLandingAboutInput
    {
        return new JazzLandingAboutInput(
            trim((string) ($section->buttonText ?? '')),
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
            trim((string) ($section->subtitle ?? '')),
            trim((string) ($section->labelText ?? '')),
            trim((string) ($section->imageUrl ?? '')),
        );
    }

    private function artistOverview(PageSection $section): JazzLandingArtistOverviewInput
    {
        $payload = $this->payload($section->content);

        return new JazzLandingArtistOverviewInput(
            trim((string) ($payload['body'] ?? '')),
            trim((string) ($payload['allFilterLabel'] ?? '')),
            trim((string) ($payload['thursdayFilterLabel'] ?? '')),
            trim((string) ($payload['fridayFilterLabel'] ?? '')),
            trim((string) ($payload['saturdayFilterLabel'] ?? '')),
            trim((string) ($payload['sundayFilterLabel'] ?? '')),
            trim((string) ($section->buttonText ?? '')),
        );
    }

    /**
     * @param FestivalPass[] $festivalPasses
     */
    private function passes(PageSection $section, array $festivalPasses = []): JazzLandingPassesInput
    {
        return new JazzLandingPassesInput(
            trim((string) ($section->title ?? '')),
            trim((string) ($section->content ?? '')),
            trim((string) ($section->subtitle ?? '')),
            array_map(
                fn(FestivalPass $pass): JazzFestivalPassInput => new JazzFestivalPassInput(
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

    private function applyHero(PageSection $section, JazzLandingHeroInput $input, callable $store): void
    {
        $section->subtitle = $this->nullable($input->eyebrow);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->tagline);
        $section->button_text = $this->nullable($input->buttonText);
        $section->image_url = $store($input->backgroundImage, $input->backgroundImageUpload);
    }

    private function applyAbout(PageSection $section, JazzLandingAboutInput $input, callable $store): void
    {
        $section->button_text = $this->nullable($input->eyebrow);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->subtitle = $this->nullable($input->imageCardTitle);
        $section->label_text = $this->nullable($input->imageCardLabel);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyArtistOverview(PageSection $section, JazzLandingArtistOverviewInput $input): void
    {
        $section->button_text = $this->nullable($input->cardButtonLabel);
        $section->content = $this->json([
            'body' => $input->introText,
            'allFilterLabel' => $input->allFilterLabel,
            'thursdayFilterLabel' => $input->thursdayFilterLabel,
            'fridayFilterLabel' => $input->fridayFilterLabel,
            'saturdayFilterLabel' => $input->saturdayFilterLabel,
            'sundayFilterLabel' => $input->sundayFilterLabel,
        ]);
    }

    private function applyPasses(PageSection $section, JazzLandingPassesInput $input): void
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
