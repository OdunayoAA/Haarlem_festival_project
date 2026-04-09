<?php

namespace App\Models\Admin\Yummy;

final class YummyLandingPageInput
{
    public function __construct(
        public readonly YummyLandingHeroInput $hero,
        public readonly YummyLandingAboutInput $about,
        public readonly YummyHowItWorksStepInput $stepOne,
        public readonly YummyHowItWorksStepInput $stepTwo,
        public readonly YummyHowItWorksStepInput $stepThree,
        public readonly YummyLandingRestaurantCardsInput $restaurantCards,
    ) {}
}
