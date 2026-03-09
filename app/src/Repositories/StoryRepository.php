<?php

namespace App\Repositories;

use App\Framework\BaseRepository;
use App\Models\Event;
use App\Models\Image;
use App\Models\Location;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

final class StoryRepository extends BaseRepository implements IStoryRepository
{
    // Find Story landing page by canonical stories slug.
    public function findLandingPage(): ?Page
    {
        $row = $this->fetchOne(
            'SELECT id, event_id, event_type_id, title, slug, created_by
             FROM pages
             WHERE slug = ?
             LIMIT 1',
            ['stories']
        );

        return $row ? $this->mapPage($row) : null;
    }

    // Find Story landing sections for one page id.
    public function findLandingSections(int $pageId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
               AND section_type IN (\'hero_banner\', \'about_section\', \'how_it_works\', \'story_cards\')
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(fn(array $row): PageSection => $this->mapPageSection($row), $rows);
    }

    // Find Story events used by landing page cards.
    public function findLandingEvents(): array
    {
        $rows = $this->fetchAll(
            'SELECT e.id, e.event_type_id, e.title, e.slug, e.description, e.hero_image, e.created_by, e.created_at
             FROM events e
             INNER JOIN event_types et ON et.id = e.event_type_id
             WHERE LOWER(et.name) IN (\'stories\', \'story\')
             ORDER BY e.id ASC'
        );

        return array_map(fn(array $row): Event => $this->mapEvent($row), $rows);
    }

    // Find one Story event by public slug.
    public function findEventBySlug(string $slug): ?Event
    {
        $row = $this->fetchOne(
            'SELECT e.id, e.event_type_id, e.title, e.slug, e.description, e.hero_image, e.created_by, e.created_at
             FROM events e
             INNER JOIN event_types et ON et.id = e.event_type_id
             WHERE e.slug = ?
               AND LOWER(et.name) IN (\'stories\', \'story\')
             LIMIT 1',
            [$slug]
        );

        return $row ? $this->mapEvent($row) : null;
    }

    // Find one Story event by numeric id.
    public function findEventById(int $eventId): ?Event
    {
        $row = $this->fetchOne(
            'SELECT e.id, e.event_type_id, e.title, e.slug, e.description, e.hero_image, e.created_by, e.created_at
             FROM events e
             INNER JOIN event_types et ON et.id = e.event_type_id
             WHERE e.id = ?
               AND LOWER(et.name) IN (\'stories\', \'story\')
             LIMIT 1',
            [$eventId]
        );

        return $row ? $this->mapEvent($row) : null;
    }

    // Find Story detail page by event id.
    public function findDetailPageByEventId(int $eventId): ?Page
    {
        $row = $this->fetchOne(
            'SELECT id, event_id, event_type_id, title, slug, created_by
             FROM pages
             WHERE event_id = ?
             LIMIT 1',
            [$eventId]
        );

        return $row ? $this->mapPage($row) : null;
    }

    // Find Story detail sections for one detail page id.
    public function findDetailSections(int $pageId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
               AND section_type IN (\'about_us\', \'sessions_timing\', \'pricing\', \'gallery\')
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(fn(array $row): PageSection => $this->mapPageSection($row), $rows);
    }

    // Find all sessions linked to one Story event.
    public function findSessionsByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, event_id, location_id, hall_id, chef_id, session_date, start_time, end_time,
                    language, total_seats, available_seats, remarks, created_at
             FROM sessions
             WHERE event_id = ?
             ORDER BY session_date ASC, start_time ASC',
            [$eventId]
        );

        return array_map(fn(array $row): Session => $this->mapSession($row), $rows);
    }

    // Find all locations linked through Story event sessions.
    public function findLocationsByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT l.id, l.name, l.address, l.city
             FROM sessions s
             INNER JOIN locations l ON l.id = s.location_id
             WHERE s.event_id = ?
             ORDER BY l.id ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): Location => new Location(
                id: (int)($row['id'] ?? 0),
                name: (string)($row['name'] ?? ''),
                address: $row['address'] ?? null,
                city: $row['city'] ?? null,
            ),
            $rows
        );
    }

    // Find all ticket prices linked through Story event sessions.
    public function findTicketPricesByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT tp.id, tp.session_id, tp.ticket_type_id, tp.price, tp.discount
             FROM ticket_prices tp
             INNER JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?
             ORDER BY tp.session_id ASC, tp.id ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): TicketPrice => new TicketPrice(
                id: (int)($row['id'] ?? 0),
                session_id: (int)($row['session_id'] ?? 0),
                ticket_type_id: (int)($row['ticket_type_id'] ?? 0),
                price: (float)($row['price'] ?? 0),
                discount: (float)($row['discount'] ?? 0),
            ),
            $rows
        );
    }

    // Find all gallery images for one Story event.
    public function findImagesByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, event_id, file_name, image_type
             FROM images
             WHERE event_id = ?
             ORDER BY id ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): Image => new Image(
                id: (int)($row['id'] ?? 0),
                event_id: $row['event_id'] !== null ? (int)$row['event_id'] : null,
                file_name: (string)($row['file_name'] ?? ''),
                image_type: (string)($row['image_type'] ?? ''),
            ),
            $rows
        );
    }

    // Map one database row to Event model.
    private function mapEvent(array $row): Event
    {
        return new Event(
            id: (int)($row['id'] ?? 0),
            event_type_id: (int)($row['event_type_id'] ?? 0),
            title: (string)($row['title'] ?? ''),
            slug: (string)($row['slug'] ?? ''),
            description: $row['description'] ?? null,
            hero_image: $row['hero_image'] ?? null,
            created_by: (int)($row['created_by'] ?? 0),
            created_at: $row['created_at'] ?? null,
        );
    }

    // Map one database row to Page model.
    private function mapPage(array $row): Page
    {
        return new Page(
            id: (int)($row['id'] ?? 0),
            event_id: $row['event_id'] !== null ? (int)$row['event_id'] : null,
            event_type_id: $row['event_type_id'] !== null ? (int)$row['event_type_id'] : null,
            title: $row['title'] ?? null,
            slug: $row['slug'] ?? null,
            created_by: (int)($row['created_by'] ?? 1),
        );
    }

    // Map one database row to PageSection model.
    private function mapPageSection(array $row): PageSection
    {
        return new PageSection(
            id: (int)($row['id'] ?? 0),
            page_id: (int)($row['page_id'] ?? 0),
            section_type: (string)($row['section_type'] ?? ''),
            title: $row['title'] ?? null,
            content: $row['content'] ?? null,
            image_url: $row['image_url'] ?? null,
        );
    }

    // Map one database row to Session model.
    private function mapSession(array $row): Session
    {
        return new Session(
            id: (int)($row['id'] ?? 0),
            event_id: (int)($row['event_id'] ?? 0),
            location_id: (int)($row['location_id'] ?? 0),
            hall_id: $row['hall_id'] !== null ? (int)$row['hall_id'] : null,
            chef_id: $row['chef_id'] !== null ? (int)$row['chef_id'] : null,
            session_date: (string)($row['session_date'] ?? ''),
            start_time: (string)($row['start_time'] ?? ''),
            end_time: (string)($row['end_time'] ?? ''),
            language: $row['language'] ?? null,
            total_seats: (int)($row['total_seats'] ?? 0),
            available_seats: (int)($row['available_seats'] ?? 0),
            remarks: $row['remarks'] ?? null,
            created_at: $row['created_at'] ?? null,
        );
    }
}