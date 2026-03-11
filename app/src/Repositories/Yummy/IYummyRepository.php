<?php
// App/Repositories/Yummy/IYummyRepository.php
namespace App\Repositories\Yummy;

use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\Yummy\YummyHero;
use App\Models\Yummy\YummyFilter;
use App\Models\Yummy\YummyRestaurant;

interface IYummyRepository
{
    public function getHero(int $eventId): ?YummyHero;

    /** @return Session[] */
    public function getSessions(int $eventId): array;

    /** @return TicketPrice[] */
    public function getPricing(int $eventId): array;

    /** @return YummyRestaurant[] */
    public function getRestaurants(): array;

    /** Get filter data bundle (cuisines, prices) */
    public function getFilters(): YummyFilter;
}
