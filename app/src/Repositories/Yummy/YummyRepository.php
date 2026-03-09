<?php
// App/Repositories/Yummy/YummyRepository.php
namespace App\Repositories\Yummy;

use App\Framework\BaseRepository;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\Yummy\YummyHero;
use App\Models\Yummy\YummyRestaurant;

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
                e.hero_image,
                l.address,
                l.city,
                COUNT(DISTINCT s.id) AS session_count,
                GROUP_CONCAT(DISTINCT c.name ORDER BY c.name SEPARATOR ', ') AS cuisines
            FROM events e
            JOIN sessions s             ON s.event_id  = e.id
            JOIN locations l            ON l.id         = s.location_id
            LEFT JOIN yummy_cuisines yc ON yc.event_id = e.id
            LEFT JOIN cuisines c        ON c.id         = yc.cuisine_id
            WHERE e.id = ?
            GROUP BY e.id, e.title, e.hero_image, l.address, l.city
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
            SELECT e.id, e.title, e.slug, e.description, e.hero_image
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = 'Yummy'
            ORDER BY e.title ASC
        ");

        return array_map(fn($row) => YummyRestaurant::fromRow($row), $rows);
    }
}
