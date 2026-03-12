<?php

namespace App\Repositories\Dance;

use App\Framework\BaseRepository;
use App\Models\Event;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;
use App\Models\Image;
use App\Models\Artist;

final class DanceRepository extends BaseRepository
{
    public function findLandingPage(): ?Page
    {
        $row = $this->fetchOne(
            'SELECT id, event_id, event_type_id, title, slug, created_by
             FROM pages
             WHERE slug = ?
             LIMIT 1',
            ['dance']
        );

        return $row ? $this->mapPage($row) : null;
    }

    public function findLandingSections(int $pageId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(fn(array $row): PageSection => $this->mapPageSection($row), $rows);
    }

    public function findArtistBySlug(string $slug): ?Artist
    {
        $row = $this->fetchOne(
            'SELECT id, name, slug, type, image_url, style, short_description
             FROM artists
             WHERE slug = ?
             LIMIT 1',
            [$slug]
    );

        if (!$row) {
            return null;
        }

        return new Artist(
            id: (int)($row['id'] ?? 0),
            name: (string)($row['name'] ?? ''),
            slug: $row['slug'] ?? null,
            type: $row['type'] ?? null,
            image_url: $row['image_url'] ?? null,
            style: $row['style'] ?? null,
            short_description: $row['short_description'] ?? null,
        );
    }

    public function findSessionsByArtistId(int $artistId): array
    {
        return $this->fetchAll(
                'SELECT
                s.id,
                s.event_id,
                s.location_id,
                s.hall_id,
                s.session_date,
                s.start_time,
                s.end_time,
                s.remarks,
                l.name AS location_name,
                l.address,
                l.city,
                e.title AS event_title
             FROM sessions s
             INNER JOIN session_artists sa ON sa.session_id = s.id
             INNER JOIN events e ON e.id = s.event_id
             INNER JOIN locations l ON l.id = s.location_id
             WHERE sa.artist_id = ?
             ORDER BY s.session_date ASC, s.start_time ASC',
            [$artistId]
        );
    }

    public function findAllDanceArtists(): array
    {
        $rows = $this->fetchAll(
        "SELECT id, name, slug, type, image_url, style, short_description
         FROM artists
         WHERE type = ?
         ORDER BY FIELD(name,
            'Nicky Romero',
            'Afrojack',
            'Armin van Buuren',
            'Tiësto',
            'Hardwell',
            'Martin Garrix'
            )",
            ['DJ']
        );

        return array_map(
            fn(array $row): Artist => new Artist(
                id: (int)($row['id'] ?? 0),
                name: (string)($row['name'] ?? ''),
                slug: $row['slug'] ?? null,
                type: $row['type'] ?? null,
                image_url: $row['image_url'] ?? null,
                style: $row['style'] ?? null,
                short_description: $row['short_description'] ?? null,
            ),
            $rows
        );
    }

    public function findDanceEvents(): array
    {
        $rows = $this->fetchAll(
            'SELECT e.id, e.event_type_id, e.title, e.slug, e.description, e.hero_image, e.created_by, e.created_at
             FROM events e
             INNER JOIN event_types et ON et.id = e.event_type_id
             WHERE LOWER(et.name) = \'dance\'
             ORDER BY e.id ASC'
        );

        return array_map(fn(array $row): Event => $this->mapEvent($row), $rows);
    }

    public function findDanceProgramCards(): array
    {
        return $this->fetchAll(
            "SELECT
                e.id,
                e.title,
                e.slug,
                e.hero_image,
                s.session_date,
                s.start_time,
                s.end_time,
                l.name AS location_name,
                MIN(tp.price) AS min_price
            FROM events e
            INNER JOIN event_types et ON et.id = e.event_type_id
            INNER JOIN sessions s ON s.event_id = e.id
            INNER JOIN locations l ON l.id = s.location_id
            LEFT JOIN ticket_prices tp ON tp.session_id = s.id
            WHERE LOWER(et.name) = 'dance'
            GROUP BY
                e.id, e.title, e.slug, e.hero_image,
                s.session_date, s.start_time, s.end_time, l.name
            ORDER BY s.session_date ASC, s.start_time ASC"
        );
    }

    public function findEventBySlug(string $slug): ?Event
    {
        $row = $this->fetchOne(
            'SELECT e.id, e.event_type_id, e.title, e.slug, e.description, e.hero_image, e.created_by, e.created_at
             FROM events e
             INNER JOIN event_types et ON et.id = e.event_type_id
             WHERE e.slug = ?
               AND LOWER(et.name) = \'dance\'
             LIMIT 1',
            [$slug]
        );

        return $row ? $this->mapEvent($row) : null;
    }

    public function findArtistsGroupedByEvent(): array
    {
        $rows = $this->fetchAll(
            "SELECT
                e.slug AS event_slug,
                a.name,
                a.slug,
                a.image_url
            FROM events e
            INNER JOIN sessions s ON s.event_id = e.id
            INNER JOIN session_artists sa ON sa.session_id = s.id
            INNER JOIN artists a ON a.id = sa.artist_id
            INNER JOIN event_types et ON et.id = e.event_type_id
            WHERE LOWER(et.name) = 'dance'
            ORDER BY e.slug, a.id"
        );

        $grouped = [];

        foreach ($rows as $row) {
            $eventSlug = $row['event_slug'];

            if (!isset($grouped[$eventSlug])) {
                $grouped[$eventSlug] = [];
            }

            $grouped[$eventSlug][] = [
                'name' => $row['name'],
                'slug' => $row['slug'],
                'image_url' => $row['image_url'],
            ];
        }

        return $grouped;
    }   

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

    public function findDetailSections(int $pageId): array
    {
        $rows = $this->fetchAll(
            'SELECT id, page_id, section_type, title, content, image_url
             FROM page_sections
             WHERE page_id = ?
             ORDER BY id ASC',
            [$pageId]
        );

        return array_map(fn(array $row): PageSection => $this->mapPageSection($row), $rows);
    }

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

    public function findArtistsByEventId(int $eventId): array
    {
        $rows = $this->fetchAll(
            'SELECT DISTINCT a.id, a.name, a.slug, a.type, a.image_url, a.style, a.short_description
             FROM artists a
             INNER JOIN session_artists sa ON sa.artist_id = a.id
             INNER JOIN sessions s ON s.id = sa.session_id
             WHERE s.event_id = ?
             ORDER BY a.name ASC',
            [$eventId]
        );

        return array_map(
            fn(array $row): Artist => new Artist(
                id: (int)($row['id'] ?? 0),
                name: (string)($row['name'] ?? ''),
                slug: (string)($row['slug'] ?? ''),
                type: $row['type'] ?? null,
                image_url: $row['image_url'] ?? null,
                style: $row['style'] ?? null,
                short_description: $row['short_description'] ?? null,
            ),
            $rows
        );
    }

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