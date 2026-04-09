<?php

namespace App\Mappers\Homepage;

use App\Models\Admin\Homepage\HomepageAboutInput;
use App\Models\Admin\Homepage\HomepageExploreInput;
use App\Models\Admin\Homepage\HomepageExploreTileInput;
use App\Models\Admin\Homepage\HomepageFeatureCardInput;
use App\Models\Admin\Homepage\HomepageHeroInput;
use App\Models\Admin\Homepage\HomepageLandingPageInput;
use App\Models\Admin\Homepage\HomepageLocationsInput;
use App\Models\Admin\Homepage\HomepageNightlifeCardInput;
use App\Models\Database\Content\PageSection;

final class HomepageLandingSectionMapper
{
    public function toInput(array $sections): HomepageLandingPageInput
    {
        return new HomepageLandingPageInput(
            $this->hero($sections['hero_banner']),
            $this->about($sections['about_section']),
            $this->explore($sections['explore']),
            $this->tile($sections['explore_tile_a']),
            $this->tile($sections['explore_tile_b']),
            $this->tile($sections['explore_tile_c']),
            $this->tile($sections['explore_tile_d']),
            $this->nightlife($sections['jazz_card']),
            $this->nightlife($sections['dance_card']),
            $this->feature($sections['history_card']),
            $this->feature($sections['stories_card']),
            $this->feature($sections['yummy_card']),
            new HomepageLocationsInput(trim((string) ($sections['locations']->title ?? ''))),
        );
    }

    public function apply(array $sections, HomepageLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['about_section'], $input->about, $store);
        $this->applyExplore($sections['explore'], $input->explore);
        $this->applyTile($sections['explore_tile_a'], $input->tileA, $store);
        $this->applyTile($sections['explore_tile_b'], $input->tileB, $store);
        $this->applyTile($sections['explore_tile_c'], $input->tileC, $store);
        $this->applyTile($sections['explore_tile_d'], $input->tileD, $store);
        $this->applyNightlife($sections['jazz_card'], $input->jazzCard, $store);
        $this->applyNightlife($sections['dance_card'], $input->danceCard, $store);
        $this->applyFeature($sections['history_card'], $input->historyCard, $store);
        $this->applyFeature($sections['stories_card'], $input->storiesCard, $store);
        $this->applyFeature($sections['yummy_card'], $input->yummyCard, $store);
        $sections['locations']->title = $this->nullable($input->locations->title);
    }

    private function hero(PageSection $section): HomepageHeroInput
    {
        $payload = $this->payload($section->content);
        return new HomepageHeroInput($this->text($payload, 'eyebrow'), $this->text($payload, 'wordmark'), $this->text($payload, 'ribbonText'), $this->text($payload, 'imageAlt'), trim((string) ($section->imageUrl ?? '')));
    }

    private function about(PageSection $section): HomepageAboutInput
    {
        $payload = $this->payload($section->content);
        return new HomepageAboutInput(trim((string) ($section->title ?? '')), trim((string) ($section->subtitle ?? '')), trim((string) ($section->labelText ?? '')), $this->text($payload, 'body'), trim((string) ($section->imageUrl ?? '')), secondaryImageUrl: $this->text($payload, 'secondaryImage'), daysLabel: $this->text($payload, 'statsDaysLabel'), eventTypesLabel: $this->text($payload, 'statsEventsLabel'), venuesLabel: $this->text($payload, 'statsVenuesLabel'));
    }

    private function explore(PageSection $section): HomepageExploreInput
    {
        return new HomepageExploreInput(trim((string) ($section->labelText ?? '')), trim((string) ($section->title ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->buttonText ?? '')), trim((string) ($section->buttonUrl ?? '')));
    }

    private function tile(PageSection $section): HomepageExploreTileInput
    {
        return new HomepageExploreTileInput(trim((string) ($section->content ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function nightlife(PageSection $section): HomepageNightlifeCardInput
    {
        return new HomepageNightlifeCardInput(trim((string) ($section->labelText ?? '')), trim((string) ($section->title ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->buttonText ?? '')), trim((string) ($section->buttonUrl ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function feature(PageSection $section): HomepageFeatureCardInput
    {
        return new HomepageFeatureCardInput(trim((string) ($section->title ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function applyHero(PageSection $section, HomepageHeroInput $input, callable $store): void
    {
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
        $section->content = $this->json(['eyebrow' => $input->eyebrow, 'wordmark' => $input->wordmark, 'ribbonText' => $input->ribbonText, 'imageAlt' => $input->imageAlt]);
    }

    private function applyAbout(PageSection $section, HomepageAboutInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->subtitle = $this->nullable($input->accentWord);
        $section->label_text = $this->nullable($input->labelText);
        $section->image_url = $store($input->primaryImageUrl, $input->primaryImageUpload);
        $section->content = $this->json([
            'body' => $input->body,
            'statsDaysLabel' => $input->daysLabel,
            'statsEventsLabel' => $input->eventTypesLabel,
            'statsVenuesLabel' => $input->venuesLabel,
            'secondaryImage' => $store($input->secondaryImageUrl, $input->secondaryImageUpload),
        ]);
    }

    private function applyExplore(PageSection $section, HomepageExploreInput $input): void
    {
        $section->label_text = $this->nullable($input->labelText);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
    }

    private function applyTile(PageSection $section, HomepageExploreTileInput $input, callable $store): void
    {
        $section->content = $this->nullable($input->content);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyNightlife(PageSection $section, HomepageNightlifeCardInput $input, callable $store): void
    {
        $section->label_text = $this->nullable($input->labelText);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyFeature(PageSection $section, HomepageFeatureCardInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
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

    private function text(array $payload, string $key): string
    {
        return is_string($payload[$key] ?? null) ? trim((string) $payload[$key]) : '';
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
