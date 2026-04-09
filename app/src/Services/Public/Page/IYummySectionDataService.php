<?php

namespace App\Services\Public\Page;

use App\Models\Public\Page\YummyRestaurantCardsSectionData;

interface IYummySectionDataService
{
    public function buildRestaurantCards(): YummyRestaurantCardsSectionData;
}
