<?php

namespace App\Services\Page;

use App\Models\Page\YummyRestaurantCardsSectionData;

interface IYummySectionDataService
{
    public function buildRestaurantCards(): YummyRestaurantCardsSectionData;
}
