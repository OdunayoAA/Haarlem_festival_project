<?php
// App/Repositories/Yummy/YummyRepository.php
namespace App\Repositories\Yummy;

use App\Framework\BaseRepository;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\Yummy\YummyHero;
use App\Models\Yummy\YummyRestaurant;
use App\Models\Yummy\YummyFilter;

class YummyRepository extends BaseRepository implements IYummyRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function getHero(int $eventId): ?YummyHero
    {
        $row = $this->fetchOne("
            SELECT
                e.title,
                MAX(CASE WHEN i.image_type = 'hero_section_bg' THEN i.file_name END) AS hero_image,
                l.address,
                l.city,
                COUNT(DISTINCT s.id) AS session_count,
                GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS cuisines
            FROM events e
            JOIN sessions s             ON s.event_id  = e.id
            JOIN locations l            ON l.id         = s.location_id
            LEFT JOIN yummy_cuisines yc ON yc.event_id = e.id
            LEFT JOIN cuisines c        ON c.id         = yc.cuisine_id
            LEFT JOIN images i          ON i.event_id   = e.id
            WHERE e.id = ?
            GROUP BY e.id, e.title, l.address, l.city
        ", [$eventId]);

        return $row ? YummyHero::fromRow($row) : null;
    }

    /** @return Session[] */
    public function getSessions(int $eventId): array
    {
        $rows = $this->fetchAll("
            SELECT id, start_time, end_time, total_seats, available_seats
            FROM sessions
            WHERE event_id = ?
            ORDER BY start_time ASC
        ", [$eventId]);

        return array_map(fn($row) => Session::fromRow($row), $rows);
    }

    /** @return TicketPrice[] */
    public function getPricing(int $eventId): array
    {
        $rows = $this->fetchAll("
            SELECT DISTINCT tt.name AS ticket_type, tp.price, tp.discount
            FROM ticket_prices tp
            JOIN ticket_types tt ON tt.id = tp.ticket_type_id
            JOIN sessions s      ON s.id  = tp.session_id
            WHERE s.event_id = ?
            GROUP BY tt.name, tp.price, tp.discount
            ORDER BY tp.price DESC
        ", [$eventId]);

        return array_map(fn($row) => TicketPrice::fromRow($row), $rows);
    }

    /** @return YummyRestaurant[] */
    public function getRestaurants(): array
    {
        $rows = $this->fetchAll("
            SELECT
                e.id,
                e.title,
                e.slug,
                e.description,
                MAX(CASE WHEN i.image_type = 'hero_section_bg' THEN i.file_name END) AS hero_image,
                MAX(CASE WHEN i.image_type = 'card_image'       THEN i.file_name END) AS card_image
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            LEFT JOIN images i   ON i.event_id = e.id
            WHERE et.name = 'Yummy'
            GROUP BY e.id, e.title, e.slug, e.description
            ORDER BY e.title ASC
        ");

        return array_map(fn($row) => YummyRestaurant::fromRow($row), $rows);
    }

    public function getCuisines(): array
    {
        $rows = $this->fetchAll("SELECT name FROM cuisines ORDER BY name ASC");
        return array_map(fn($r) => $r['name'], $rows);
    }

    public function getRegularPrices(): array
    {
        $rows = $this->fetchAll("
            SELECT DISTINCT price
            FROM ticket_prices
            WHERE ticket_type_id = 1
            ORDER BY price ASC
        ");
        return array_map(fn($r) => (float)$r['price'], $rows);
    }

    public function getFilters(): YummyFilter
    {
        $cuisines = $this->getCuisines();
        $prices   = $this->getRegularPrices();
        return new YummyFilter($cuisines, $prices);
    }
}
