<?php

namespace App\Repositories\TicketType;

use App\Framework\BaseRepository;
use App\Models\Database\Commerce\TicketType;

final class TicketTypeRepository extends BaseRepository implements ITicketTypeRepository
{
    private const SELECT_FIELDS = '
        id,
        name,
        is_all_access
    ';

    // Maps one ticket-type row into the typed shared ticket-type model.
    private function mapRowToTicketType(array $row): TicketType
    {
        return TicketType::fromRow($row);
    }

    /**
     * @return TicketType[]
     */
    // Loads every shared ticket type so the CMS can build pricing rows from the DB.
    public function findAll(): array
    {
        $rows = $this->fetchAll(
            'SELECT ' . self::SELECT_FIELDS . '
             FROM ticket_types
             ORDER BY is_all_access ASC, name ASC'
        );

        return array_map(
            fn(array $row): TicketType => $this->mapRowToTicketType($row),
            $rows
        );
    }
}
