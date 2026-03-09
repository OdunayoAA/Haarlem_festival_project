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
               AND section_type IN (\'about_us\', \'sessions_timing\', \'pricing\', \'gallery\')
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

    public function savePage(Page $page): void
    {
        if ($page->id !== null && $page->id > 0) {
            $this->exec(
                'UPDATE pages
                 SET event_id = ?, event_type_id = ?, title = ?, slug = ?, created_by = ?
                 WHERE id = ?',
                [
                    $page->event_id,
                    $page->event_type_id,
                    $page->title,
                    $page->slug,
                    $page->created_by,
                    $page->id,
                ]
            );
            return;
        }

        $pageId = $this->insertId(
            'INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
             VALUES (?, ?, ?, ?, ?)',
            [
                $page->event_id,
                $page->event_type_id,
                $page->title,
                $page->slug,
                $page->created_by,
            ]
        );

        $page->id = $pageId;
    }

    public function savePageSections(int $pageId, array $sections): void
    {
        foreach ($sections as $section) {
            if (!$section instanceof PageSection) {
                continue;
            }

            $sectionType = trim($section->section_type);
            if ($sectionType === '') {
                continue;
            }

            if ($section->id !== null && $section->id > 0) {
                $this->exec(
                    'UPDATE page_sections
                     SET section_type = ?, title = ?, content = ?, image_url = ?
                     WHERE id = ? AND page_id = ?',
                    [
                        $sectionType,
                        $section->title,
                        $section->content,
                        $section->image_url,
                        $section->id,
                        $pageId,
                    ]
                );
                continue;
            }

            $sectionId = $this->insertId(
                'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $pageId,
                    $sectionType,
                    $section->title,
                    $section->content,
                    $section->image_url,
                ]
            );

            $section->id = $sectionId;
            $section->page_id = $pageId;
        }
    }

    public function saveEvent(Event $event): void
    {
        if ($event->id !== null && $event->id > 0) {
            $this->exec(
                'UPDATE events
                 SET event_type_id = ?, title = ?, slug = ?, description = ?, hero_image = ?
                 WHERE id = ?',
                [
                    $event->event_type_id,
                    $event->title,
                    $event->slug,
                    $event->description,
                    $event->hero_image,
                    $event->id,
                ]
            );
            return;
        }

        $eventId = $this->insertId(
            'INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->created_by,
            ]
        );

        $event->id = $eventId;
    }

    public function replaceSessions(int $eventId, array $sessions): void
    {
        $this->exec(
            'DELETE tp
             FROM ticket_prices tp
             INNER JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?',
            [$eventId]
        );
        $this->exec('DELETE FROM sessions WHERE event_id = ?', [$eventId]);

        foreach ($sessions as $session) {
            if (!$session instanceof Session) {
                continue;
            }

            $sessionId = $this->insertId(
                'INSERT INTO sessions (event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $eventId,
                    $session->location_id,
                    $session->hall_id,
                    $session->chef_id,
                    $session->session_date,
                    $session->start_time,
                    $session->end_time,
                    $session->language,
                    $session->total_seats,
                    $session->available_seats,
                    $session->remarks,
                ]
            );

            $session->id = $sessionId;
            $session->event_id = $eventId;
        }
    }

    public function replaceTicketPrices(int $eventId, array $ticketPrices): void
    {
        $this->exec(
            'DELETE tp
             FROM ticket_prices tp
             INNER JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?',
            [$eventId]
        );

        foreach ($ticketPrices as $ticketPrice) {
            if (!$ticketPrice instanceof TicketPrice || $ticketPrice->session_id <= 0) {
                continue;
            }

            $ticketPriceId = $this->insertId(
                'INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
                 VALUES (?, ?, ?, ?)',
                [
                    $ticketPrice->session_id,
                    $ticketPrice->ticket_type_id,
                    $ticketPrice->price,
                    $ticketPrice->discount,
                ]
            );

            $ticketPrice->id = $ticketPriceId;
        }
    }

    public function replaceImages(int $eventId, array $images): void
    {
        $this->exec('DELETE FROM images WHERE event_id = ?', [$eventId]);

        foreach ($images as $image) {
            if (!$image instanceof Image) {
                continue;
            }

            $fileName = trim($image->file_name);
            if ($fileName === '') {
                continue;
            }

            $imageId = $this->insertId(
                'INSERT INTO images (event_id, file_name, image_type)
                 VALUES (?, ?, ?)',
                [
                    $eventId,
                    $fileName,
                    $image->image_type,
                ]
            );

            $image->id = $imageId;
            $image->event_id = $eventId;
        }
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
