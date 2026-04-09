<?php

namespace App\Models\Admin\Homepage;

final class HomepageLandingPageInput
{
    public function __construct(
        public readonly HomepageHeroInput $hero,
        public readonly HomepageAboutInput $about,
        public readonly HomepageExploreInput $explore,
        public readonly HomepageExploreTileInput $tileA,
        public readonly HomepageExploreTileInput $tileB,
        public readonly HomepageExploreTileInput $tileC,
        public readonly HomepageExploreTileInput $tileD,
        public readonly HomepageNightlifeCardInput $jazzCard,
        public readonly HomepageNightlifeCardInput $danceCard,
        public readonly HomepageFeatureCardInput $historyCard,
        public readonly HomepageFeatureCardInput $storiesCard,
        public readonly HomepageFeatureCardInput $yummyCard,
        public readonly HomepageLocationsInput $locations,
    ) {}
}
