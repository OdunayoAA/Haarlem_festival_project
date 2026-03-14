<?php

namespace App\ViewModels\Homepage;

final class HomepageViewModel
{
    public function __construct(
        public HeroSectionViewModel $hero,
        public StatsSectionViewModel $stats,
        public AboutSectionViewModel $about,
        public ExploreSectionViewModel $explore,
        public PromoSectionViewModel $history,
        public PromoSectionViewModel $stories,
        public PromoSectionViewModel $promoJazz,
        public PromoSectionViewModel $promoLate,
        public FoodSectionViewModel $food,
        public LocationsSectionViewModel $locations,
        public string $title = 'Haarlem Festival',
        public string $css = '/css/homepage/index.css',
    ) {}
}