<?php

namespace App\Mappers\Yummy;

use App\Models\Admin\Yummy\YummyHowItWorksStepInput;
use App\Models\Admin\Yummy\YummyLandingAboutInput;
use App\Models\Admin\Yummy\YummyLandingHeroInput;
use App\Models\Admin\Yummy\YummyLandingPageInput;
use App\Models\Admin\Yummy\YummyLandingRestaurantCardsInput;
use App\Models\Database\Content\PageSection;

final class YummyLandingSectionMapper
{
    public function toInput(array $sections): YummyLandingPageInput
    {
        return new YummyLandingPageInput(
            $this->hero($sections['hero_banner']),
            $this->about($sections['about_section']),
            $this->step($sections['how_it_works'][0] ?? null),
            $this->step($sections['how_it_works'][1] ?? null),
            $this->step($sections['how_it_works'][2] ?? null),
            $this->restaurantCards($sections['restaurant_cards']),
        );
    }

    public function apply(array $sections, YummyLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['about_section'], $input->about, $store);
        $this->applyStep($sections['how_it_works'][0], $input->stepOne, $store);
        $this->applyStep($sections['how_it_works'][1], $input->stepTwo, $store);
        $this->applyStep($sections['how_it_works'][2], $input->stepThree, $store);
        $this->applyRestaurantCards($sections['restaurant_cards'], $input->restaurantCards);
    }

    private function hero(PageSection $section): YummyLandingHeroInput
    {
        return new YummyLandingHeroInput(trim((string) ($section->title ?? '')), trim((string) ($section->labelText ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function about(PageSection $section): YummyLandingAboutInput
    {
        return new YummyLandingAboutInput(trim((string) ($section->title ?? '')), trim((string) ($section->labelText ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function step(?PageSection $section): YummyHowItWorksStepInput
    {
        if ($section === null) {
            return new YummyHowItWorksStepInput('', '', '');
        }
        return new YummyHowItWorksStepInput(trim((string) ($section->title ?? '')), trim((string) ($section->content ?? '')), trim((string) ($section->imageUrl ?? '')));
    }

    private function restaurantCards(PageSection $section): YummyLandingRestaurantCardsInput
    {
        return new YummyLandingRestaurantCardsInput(trim((string) ($section->title ?? '')), trim((string) ($section->content ?? '')));
    }

    private function applyHero(PageSection $section, YummyLandingHeroInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->label_text = $this->nullable($input->labelText);
        $section->content = $this->nullable($input->body);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyAbout(PageSection $section, YummyLandingAboutInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->label_text = $this->nullable($input->labelText);
        $section->content = $this->nullable($input->body);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyStep(PageSection $section, YummyHowItWorksStepInput $input, callable $store): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
        $section->image_url = $store($input->imageUrl, $input->imageUpload);
    }

    private function applyRestaurantCards(PageSection $section, YummyLandingRestaurantCardsInput $input): void
    {
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->body);
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
